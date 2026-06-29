<?php

declare(strict_types = 1);

namespace App\Services;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Sale;
use App\Models\SefazConfig;
use App\Models\SefazNfeProtocol;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleXMLElement;

/**
 * SEFAZ NF-e Service — emits Brazilian Electronic Invoice (NF-e).
 *
 * Architecture reference:
 * https://www.nfe.fazenda.gov.br/portal/webServices.aspx
 *
 * Required: A1 certificate (.pfx or .p12) stored in storage/app/sefaz/certificates/
 * Required env vars:
 *   SEFAZ_HOMOLOG_URL=https://hom.nfe.fazenda.gov.br
 *   SEFAZ_PROD_URL=https://www.nfe.fazenda.gov.br
 *   SEFAZ_STATE=SP
 *
 * The actual XML signing and SOAP envelope follows the
 * NF-e RelaxNG schema (Manual de Orientação v7.00).
 * For production use, integrate the `sped-nfe` or `nfelib` package.
 */
class SefazNFeService
{
    public function __construct(
        private readonly string $storageDisk = 'local',
    ) {
    }

    /**
     * Find the active SEFAZ config for the given tenant, or the global one.
     */
    public function resolveConfig(Tenant $tenant): ?SefazConfig
    {
        return $tenant->sefazConfigs()
            ->where('is_active', true)
            ->first();
    }

    /**
     * Build the complete NF-e XML for a given Sale.
     *
     * This follows the NT 2016.002 v1.60 /Leiaute NF-e 4.00 schema.
     * Returns a SimpleXMLElement ready to be signed.
     *
     * @return SimpleXMLElement The signed-or-unsigned-NFe XML
     */
    public function buildNFeXml(Sale $sale, SefazConfig $sefazConfig): SimpleXMLElement
    {
        $invoice = $sale->invoice;
        $client  = $sale->project?->client;

        $nfeKey = $this->generateNFeKey($sefazConfig, $sale);
        $now    = now()->format('Y-m-d\TH:i:sP');

        $xml = new SimpleXMLElement(
            '<?xml version="1.0" encoding="UTF-8"?>'
            . '<nfeProc versao="4.00" xmlns="http://www.portalfiscal.inf.br/nfe">'
            . '<NFe xmlns="http://www.portalfiscal.inf.br/nfe"><infNFe versao="4.00"/></NFe>'
            . '</nfeProc>'
        );

        $infNFe = $xml->NFe->infNFe;
        $infNFe->addAttribute('Id', 'NFe' . $nfeKey);

        // ─── IDE (Identificação) ───────────────────────────────────────────
        $ide = $infNFe->addChild('ide');
        $ide->addChild('cUF', $this->stateIbgeCode($sefazConfig->state));
        $ide->addChild('cNF', str_pad((string) random_int(1, 99999999), 8, '0', STR_PAD_LEFT));
        $ide->addChild('natOp', 'Venda de mercadoria adquirida');
        $ide->addChild('mod', '55');       // 55 = NF-e
        $ide->addChild('serie', '1');
        $ide->addChild('nNF', $invoice?->nfe_number ?? '1');
        $ide->addChild('dhEmi', $now);
        $ide->addChild('dhSaiEnt', $now);
        $ide->addChild('tpNF', '0');       // 0=Entrada, 1=Saída
        $ide->addChild('idDest', '1');     // 1=Interna
        $ide->addChild('cMunFG', $sale->project?->environment?->city_ibge_code ?? '3550308');
        $ide->addChild('tpImp', '1');      // 1=DANFE normal
        $ide->addChild('tpEmis', '1');     // 1=Normal
        $ide->addChild('cDV', substr($nfeKey, -1));
        $ide->addChild('tpAmb', $sefazConfig->isProduction() ? '1' : '2'); // 1=Produção, 2=Homologação
        $ide->addChild('verProc', 'Marc0ERP/1.0');
        $ide->addChild('cNF', str_pad((string) random_int(1, 99999999), 8, '0', STR_PAD_LEFT));

        // ─── Emitente (tenant) ────────────────────────────────────────────
        $emit = $infNFe->addChild('emit');
        $emit->addChild('CNPJ', preg_replace('/\D/', '', $sefazConfig->tenant->cnpj ?? ''));
        $emit->addChild('xNome', $sefazConfig->tenant->name);
        $emit->addChild('IE', $sefazConfig->tenant->ie ?? '');
        $emit->addChild('CRT', '1'); // 1=Simples Nacional, 3=Regime Normal

        $emitAddr = $emit->addChild('enderEmit');
        $emitAddr->addChild('xLgr', $sefazConfig->tenant->address?->street ?? 'Rua Principal');
        $emitAddr->addChild('nro', $sefazConfig->tenant->address?->number ?? 'S/N');
        $emitAddr->addChild('xBairro', $sefazConfig->tenant->address?->district ?? 'Centro');
        $emitAddr->addChild('cMun', $sefazConfig->tenant->address?->city_ibge_code ?? '3550308');
        $emitAddr->addChild('xMun', $sefazConfig->tenant->address?->city ?? 'São Paulo');
        $emitAddr->addChild('UF', $sefazConfig->state);
        $emitAddr->addChild('CEP', preg_replace('/\D/', '', $sefazConfig->tenant->address?->zip ?? '01000000'));
        $emitAddr->addChild('cPais', '1058');
        $emitAddr->addChild('xPais', 'BRASIL');
        $emitAddr->addChild('fone', preg_replace('/\D/', '', $sefazConfig->tenant->phone ?? ''));

        // ─── Destinatário (client) ────────────────────────────────────────
        if ($client) {
            $dest        = $infNFe->addChild('dest');
            $destCpfCnpj = $client->cpf_cnpj
                ? (strlen($client->cpf_cnpj) === 14 ? 'CNPJ' : 'CPF')
                : 'CNPJ';
            $dest->addChild($destCpfCnpj, preg_replace('/\D/', '', $client->cpf_cnpj ?? ''));
            $dest->addChild('xNome', $client->name);
            $dest->addChild('indIEDest', '9'); // 9=Não contribuinte

            if ($client->ie) {
                $dest->addChild('IE', $client->ie);
            }

            $destAddr = $dest->addChild('enderDest');
            $destAddr->addChild('xLgr', $client->address?->street ?? '');
            $destAddr->addChild('nro', $client->address?->number ?? '');
            $destAddr->addChild('xBairro', $client->address?->district ?? '');
            $destAddr->addChild('cMun', $client->address?->city_ibge_code ?? '');
            $destAddr->addChild('xMun', $client->address?->city ?? '');
            $destAddr->addChild('UF', $client->address?->state ?? '');
            $destAddr->addChild('CEP', preg_replace('/\D/', '', $client->address?->zip ?? ''));
            $destAddr->addChild('cPais', '1058');
            $destAddr->addChild('xPais', 'BRASIL');
        }

        // ─── Produtos (det) ───────────────────────────────────────────────
        $sale->load(['items.product', 'installments']);

        foreach ($sale->items as $item) {
            $product = $item->product;
            $det     = $infNFe->addChild('det');
            $det->addAttribute('nItem', (string) $item->id);

            $prod = $det->addChild('prod');
            $prod->addChild('cProd', (string) $product->id);
            $prod->addChild('cEAN', 'SEM GTIN');
            $prod->addChild('xProd', $product->brand . ' ' . $product->slug);
            $prod->addChild('NCM', $product->ncm ?? '94036000');
            $prod->addChild('CFOP', '5102'); // Venda de mercadoria
            $prod->addChild('uCom', $product->measurementUnit?->code ?? 'UN');
            $prod->addChild('qCom', number_format((float) $item->quantity, 4, '.', ''));
            $prod->addChild('vUnCom', number_format((float) $item->unit_price, 4, '.', ''));
            $prod->addChild('vProd', number_format((float) $item->subtotal, 2, '.', ''));
            $prod->addChild('cEANTrib', 'SEM GTIN');
            $prod->addChild('uTrib', $product->measurementUnit?->code ?? 'UN');
            $prod->addChild('qTrib', number_format((float) $item->quantity, 4, '.', ''));
            $prod->addChild('vUnTrib', number_format((float) $item->unit_price, 4, '.', ''));
            $prod->addChild('indTot', '1');

            $imposto  = $det->addChild('imposto');
            $ICMS     = $imposto->addChild('ICMS');
            $ICMSItem = $ICMS->addChild('ICMS00');
            $ICMSItem->addChild('orig', '0');
            $ICMSItem->addChild('CST', '00');
            $ICMSItem->addChild('modBC', '0');
            $ICMSItem->addChild('vBC', number_format((float) $item->subtotal, 2, '.', ''));
            $ICMSItem->addChild('pICMS', '0.00');
            $ICMSItem->addChild('vICMS', '0.00');

            $PIS     = $imposto->addChild('PIS');
            $PISItem = $PIS->addChild('PISAliq');
            $PISItem->addChild('CST', '01');
            $PISItem->addChild('vBC', number_format((float) $item->subtotal, 2, '.', ''));
            $PISItem->addChild('pPIS', '1.65');
            $PISItem->addChild('vPIS', number_format((float) $item->subtotal * 0.0165, 2, '.', ''));

            $COFINS     = $imposto->addChild('COFINS');
            $COFINSItem = $COFINS->addChild('COFINSAliq');
            $COFINSItem->addChild('CST', '01');
            $COFINSItem->addChild('vBC', number_format((float) $item->subtotal, 2, '.', ''));
            $COFINSItem->addChild('pCOFINS', '7.60');
            $COFINSItem->addChild('vCOFINS', number_format((float) $item->subtotal * 0.076, 2, '.', ''));
        }

        // ─── Totais ────────────────────────────────────────────────────────
        $total   = $infNFe->addChild('total');
        $ICMSTot = $total->addChild('ICMSTot');
        $ICMSTot->addChild('vBC', '0.00');
        $ICMSTot->addChild('vICMS', '0.00');
        $ICMSTot->addChild('vICMSDeson', '0.00');
        $ICMSTot->addChild('vFCP', '0.00');
        $ICMSTot->addChild('vBCST', '0.00');
        $ICMSTot->addChild('vST', '0.00');
        $ICMSTot->addChild('vFCPST', '0.00');
        $ICMSTot->addChild('vFCPSTRet', '0.00');
        $ICMSTot->addChild('vProd', number_format((float) $sale->items->sum('subtotal'), 2, '.', ''));
        $ICMSTot->addChild('vFrete', '0.00');
        $ICMSTot->addChild('vSeg', '0.00');
        $ICMSTot->addChild('vDesc', number_format((float) $sale->discount, 2, '.', ''));
        $ICMSTot->addChild('vII', '0.00');
        $ICMSTot->addChild('vIOF', '0.00');
        $ICMSTot->addChild('vIPI', '0.00');
        $ICMSTot->addChild('vIPIDevol', '0.00');
        $ICMSTot->addChild('vPIS', number_format((float) $sale->items->sum('subtotal') * 0.0165, 2, '.', ''));
        $ICMSTot->addChild('vCOFINS', number_format((float) $sale->items->sum('subtotal') * 0.076, 2, '.', ''));
        $ICMSTot->addChild('vOutro', '0.00');
        $ICMSTot->addChild('vNF', number_format((float) $sale->total, 2, '.', ''));

        // ─── Cobrança (duplicate payment info from Sale) ─────────────────
        if ($sale->installments->count() > 0) {
            $cobr = $infNFe->addChild('cobr');

            foreach ($sale->installments as $idx => $installment) {
                $dup = $cobr->addChild('dup');
                $dup->addChild('nDup', str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT));
                $dup->addChild('dVenc', $installment->due_date->format('Y-m-d'));
                $dup->addChild('vDup', number_format((float) $installment->amount, 2, '.', ''));
            }
        }

        // ─── Info Adicional ───────────────────────────────────────────────
        $infAdic = $infNFe->addChild('infAdic');
        $infAdic->addChild('infCpl', 'Marc0ERP — gerado automaticamente');

        return $xml;
    }

    /**
     * Submit a built NFe XML to the SEFAZ authorization WebService.
     *
     * The XML must first be signed with the A1 certificate using XMLDSig
     * (SHA-1 with RSA for the signature algorithm).
     *
     * For production, use `sped-nfe` or `nfelib` to handle:
     *  - Certificate loading from PFX/P12
     *  - XMLDSig signature (sha1WithRSAEncryption)
     *  - Correct SOAP envelope construction
     *  - Timeout handling and retry logic
     *
     * @param  SimpleXMLElement|string  $nfeXml  Signed NFe XML
     * @return array{status: string, protocol?: SefazNfeProtocol, error?: string}
     */
    public function submitNFe(SimpleXMLElement | string $nfeXml, SefazConfig $sefazConfig, Invoice $invoice): array
    {
        if (is_string($nfeXml)) {
            $nfeXml = new SimpleXMLElement($nfeXml);
        }

        $nfeKey   = $this->extractNFeKey($nfeXml);
        $apiUrl   = $sefazConfig->getApiUrl('/NFeAutorizacao4/NFeAutorizacao4.asmx');
        $envelope = $this->buildSoapEnvelope($nfeXml->asXML(), $sefazConfig);

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Content-Type' => 'application/soap+xml; charset=utf-8',
                    'action'       => 'http://www.portalfiscal.inf.br/nfe/wsdl/NFeAutorizacao4',
                ])
                ->timeout(30)
                ->withOptions([
                    'cert'       => $this->resolveCertificatePath($sefazConfig),
                    'passphrase' => $sefazConfig->certificate_password,
                ])
                ->send('POST', $apiUrl, ['body' => $envelope]);

            return $this->parseSubmitResponse($response->body(), $sefazConfig, $invoice, $nfeKey);
        } catch (\Throwable $throwable) {
            Log::error('SEFAZ NF-e submission failed', [
                'config_id' => $sefazConfig->id,
                'error'     => $throwable->getMessage(),
            ]);

            return [
                'status' => 'error',
                'error'  => $throwable->getMessage(),
            ];
        }
    }

    /**
     * Consult the authorization protocol from SEFAZ.
     *
     * After submitting, poll this endpoint to get the protocolo de autorização
     * (evento 110111). Without this protocol the NF-e is not valid.
     */
    public function consultProtocol(SefazConfig $sefazConfig, Invoice $invoice, string $nfeKey): array
    {
        $apiUrl = $sefazConfig->getApiUrl('/NFeConsultaProtocolo4/NFeConsultaProtocolo4.asmx');

        $cUF   = $this->stateIbgeCode($sefazConfig->state);
        $tpAmb = $sefazConfig->isProduction() ? '1' : '2';

        $xmlBody = <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <soap12:Envelope xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
          <soap12:Header/>
          <soap12:Body>
            <nfeDadosMsg xmlns="http://www.portalfiscal.inf.br/nfe/wsdl/NFeConsultaProtocolo4">
              <nfeCabecMsg xmlns="http://www.portalfiscal.inf.br/nfe/wsdl/NFeConsultaProtocolo4">
                <cUF>{$cUF}</cUF>
                <versaoDados>4.00</versaoDados>
              </nfeCabecMsg>
              <nfeDadosMsg xmlns="http://www.portalfiscal.inf.br/nfe/wsdl/NFeConsultaProtocolo4">
                <consSitNFe xmlns="http://www.portalfiscal.inf.br/nfe">
                  <tpAmb>{$tpAmb}</tpAmb>
                  <versao>4.00</versao>
                  <xServ>CONSULTAR</xServ>
                  <chNFe>{$nfeKey}</chNFe>
                </consSitNFe>
              </nfeDadosMsg>
            </nfeDadosMsg>
          </soap12:Body>
        </soap12:Envelope>
        XML;

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Content-Type' => 'application/soap+xml; charset=utf-8',
                ])
                ->timeout(20)
                ->withOptions([
                    'cert'       => $this->resolveCertificatePath($sefazConfig),
                    'passphrase' => $sefazConfig->certificate_password,
                ])
                ->send('POST', $apiUrl, ['body' => $xmlBody]);

            return $this->parseProtocolResponse($response->body());
        } catch (\Throwable $throwable) {
            return [
                'status' => 'error',
                'error'  => $throwable->getMessage(),
            ];
        }
    }

    /**
     * Cancel an authorized NF-e (evento 110111).
     *
     * @param SefazNfeProtocol $sefazNfeProtocol Valid authorization protocol
     * @param  string  $justification  Min 15 characters justification
     */
    public function cancelNFe(SefazNfeProtocol $sefazNfeProtocol, string $justification): array
    {
        if (mb_strlen($justification) < 15) {
            return ['status' => 'error', 'error' => 'Justificativa deve ter no mínimo 15 caracteres.'];
        }

        $config      = $sefazNfeProtocol->config;
        $apiUrl      = $config->getApiUrl('/NFeCancelamento4/NFeCancelamento4.asmx');
        $cUF         = $this->stateIbgeCode($config->state);
        $tpAmb       = $config->isProduction() ? '1' : '2';
        $cnpj        = $this->stateCnpj($config);
        $idLote      = $this->generateLoteId();
        $cancelKey   = $this->generateCancelKey($sefazNfeProtocol->nfe_key, now()->format('YmdHis'));
        $just        = $justification;
        $dhEvento    = now()->format('Y-m-d\TH:i:sP');
        $nfeKey      = $sefazNfeProtocol->nfe_key;
        $protocolNum = $sefazNfeProtocol->protocol_number;

        $xmlBody = <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <soap12:Envelope xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
          <soap12:Header/>
          <soap12:Body>
            <nfeDadosMsg xmlns="http://www.portalfiscal.inf.br/nfe/wsdl/NFeCancelamento4">
              <nfeCabecMsg xmlns="http://www.portalfiscal.inf.br/nfe/wsdl/NFeCancelamento4">
                <cUF>{$cUF}</cUF>
                <versaoDados>4.00</versaoDados>
              </nfeCabecMsg>
              <nfeDadosMsg xmlns="http://www.portalfiscal.inf.br/nfe/wsdl/NFeCancelamento4">
                <envEvento xmlns="http://www.portalfiscal.inf.br/nfe" versao="1.00">
                  <idLote>{$idLote}</idLote>
                  <evento xmlns="http://www.portalfiscal.inf.br/nfe">
                    <infEvento Id="ID{$cancelKey}">
                      <cUF>{$cUF}</cUF>
                      <tpAmb>{$tpAmb}</tpAmb>
                      <CNPJ>{$cnpj}</CNPJ>
                      <chNFe>{$nfeKey}</chNFe>
                      <dhEvento>{$dhEvento}</dhEvento>
                      <tpEvento>110111</tpEvento>
                      <nSeqEvento>1</nSeqEvento>
                      <verEvento>1.00</verEvento>
                      <detEvento>
                        <evCancNFe>
                          <descEvento>Cancelamento</descEvento>
                          <nProt>{$protocolNum}</nProt>
                          <xJust>{$just}</xJust>
                        </evCancNFe>
                      </detEvento>
                    </infEvento>
                  </evento>
                </envEvento>
              </nfeDadosMsg>
            </nfeDadosMsg>
          </soap12:Body>
        </soap12:Envelope>
        XML;

        try {
            $response = Http::withoutVerifying()
                ->withHeaders(['Content-Type' => 'application/soap+xml; charset=utf-8'])
                ->timeout(20)
                ->withOptions([
                    'cert'       => $this->resolveCertificatePath($config),
                    'passphrase' => $config->certificate_password,
                ])
                ->send('POST', $apiUrl, ['body' => $xmlBody]);

            return $this->parseCancelResponse($response->body(), $sefazNfeProtocol);
        } catch (\Throwable $throwable) {
            return ['status' => 'error', 'error' => $throwable->getMessage()];
        }
    }

    /**
     * Enter contingency (offline) mode — generate NF-e in contingency format
     * (DANFE impresso com texto "DAMFE EM CONTINGÊNCIA").
     *
     * When the SEFAZ web service is unavailable, this generates a special
     * offline XML that can be transmitted later via SVC-AN or SVC-RS.
     */
    public function enterContingency(Sale $sale, SefazConfig $sefazConfig): SimpleXMLElement
    {
        $xml = $this->buildNFeXml($sale, $sefazConfig);

        // Change emission type to contingency
        $infNFe      = $xml->NFe->infNFe;
        $ide         = $infNFe->ide;
        $ide->tpEmis = '4'; // 4 = FS-DA (Formulário de Segurança — Contingência)

        return $xml;
    }

    /**
     * Generate the unique NF-e key (chave de acesso) for this invoice.
     * Format: cUF(2) + AAMM(4) + CNPJ(14) + mod(2) + serie(3) + nNF(9) + cNF(9) + cDV(1) = 44 digits
     */
    public function generateNFeKey(SefazConfig $sefazConfig, Sale $sale): string
    {
        $cUF   = str_pad($this->stateIbgeCode($sefazConfig->state), 2, '0', STR_PAD_LEFT);
        $aamm  = now()->format('ym');
        $cnpj  = preg_replace('/\D/', '', $sefazConfig->tenant->cnpj ?? '');
        $mod   = '55';
        $serie = str_pad('1', 3, '0', STR_PAD_LEFT);
        $nNF   = str_pad($sale->invoice?->nfe_number ?? '1', 9, '0', STR_PAD_LEFT);
        $cNF   = str_pad((string) random_int(1, 99999999), 8, '0', STR_PAD_LEFT);

        $base = $cUF . $aamm . $cnpj . $mod . $serie . $nNF . $cNF;

        return $base . $this->calculateDV44($base);
    }

    // ─── Private helpers ────────────────────────────────────────────────

    private function buildSoapEnvelope(string $xmlContent, SefazConfig $sefazConfig): string
    {
        $cUF    = $this->stateIbgeCode($sefazConfig->state);
        $xmlEsc = $this->escapeXml($xmlContent);

        return <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <soap12:Envelope xmlns:soap12="http://www.w3.org/2003/05/soap-envelope"
                         xmlns:nfe="http://www.portalfiscal.inf.br/nfe/wsdl/NFeAutorizacao4">
          <soap12:Header/>
          <soap12:Body>
            <nfe:nfeDadosMsg>
              <nfe:nfeCabecMsg>
                <nfe:cUF>{$cUF}</nfe:cUF>
                <nfe:versaoDados>4.00</nfe:versaoDados>
              </nfe:nfeCabecMsg>
              <nfe:nfeDadosMsg><nfe:xml xmlns:nfe="http://www.portalfiscal.inf.br/nfe">{$xmlEsc}</nfe:xml></nfe:nfeDadosMsg>
            </nfe:nfeDadosMsg>
          </soap12:Body>
        </soap12:Envelope>
        XML;
    }

    private function parseSubmitResponse(string $body, SefazConfig $sefazConfig, Invoice $invoice, string $nfeKey): array
    {
        // Extract protocol number from SEFAZ response XML
        $xml = @simplexml_load_string($body);

        if (! $xml) {
            return ['status' => 'error', 'error' => 'Resposta inválida do SEFAZ.'];
        }

        $xml->registerXPathNamespace('nfe', 'http://www.portalfiscal.inf.br/nfe/wsdl/NFeAutorizacao4');
        $protNFe = $xml->xpath('//nfe:protNFe') ?: $xml->xpath('//protNFe');

        if (! $protNFe) {
            $rejeicoes = $xml->xpath('//nfe:cMsg') ?: [];
            $msg       = $rejeicoes[0] ?? null;

            return [
                'status' => 'rejected',
                'error'  => $msg ? (string) $msg : 'NF-e rejeitada pelo SEFAZ.',
            ];
        }

        /** @var SimpleXMLElement $protocol */
        $protocol = $protNFe[0];
        $nProt    = (string) ($protocol->nProt ?? '');
        $dhRecbto = (string) ($protocol->dhRecbto ?? now()->toIsoString());
        $cStat    = (string) ($protocol->cStat ?? '100');

        $protocolXml = 'invoices/xml/' . $invoice->id . '_protocol_' . time() . '.xml';
        Storage::disk($this->storageDisk)->put($protocolXml, $body);

        $protocolModel = SefazNfeProtocol::create([
            'tenant_id'          => $sefazConfig->tenant_id,
            'sefaz_config_id'    => $sefazConfig->id,
            'invoice_id'         => $invoice->id,
            'nfe_key'            => $nfeKey,
            'nfe_number'         => $invoice->nfe_number,
            'protocol_number'    => $nProt,
            'authorization_date' => $dhRecbto,
            'protocol_xml'       => $protocolXml,
            'status'             => $cStat === '100' ? SefazNfeProtocol::STATUS_AUTHORIZED : SefazNfeProtocol::STATUS_DENIED,
        ]);

        return [
            'status'   => $cStat === '100' ? 'authorized' : 'denied',
            'protocol' => $protocolModel,
        ];
    }

    private function parseProtocolResponse(string $body): array
    {
        $xml = @simplexml_load_string($body);

        if (! $xml) {
            return ['status' => 'error', 'error' => 'Resposta inválida do SEFAZ.'];
        }

        $xml->registerXPathNamespace('', 'http://www.portalfiscal.inf.br/nfe');
        $protNFe = $xml->xpath('//protNFe') ?: $xml->xpath('//nfe:protNFe');

        if (! $protNFe) {
            return ['status' => 'error', 'error' => 'Protocolo não encontrado.'];
        }

        /** @var SimpleXMLElement $protocol */
        $protocol = $protNFe[0];
        $cStat    = (string) ($protocol->cStat ?? '');

        return [
            'status'   => $cStat === '100' ? 'authorized' : 'pending',
            'protocol' => $protocol,
            'cStat'    => $cStat,
        ];
    }

    private function parseCancelResponse(string $body, SefazNfeProtocol $sefazNfeProtocol): array
    {
        $xml = @simplexml_load_string($body);

        if (! $xml) {
            return ['status' => 'error', 'error' => 'Resposta inválida do SEFAZ.'];
        }

        $xml->registerXPathNamespace('', 'http://www.portalfiscal.inf.br/nfe');
        $retEvento = $xml->xpath('//retEvento') ?: $xml->xpath('//nfe:retEvento');

        if (! $retEvento) {
            return ['status' => 'error', 'error' => 'Cancelamento não autorizado.'];
        }

        /** @var SimpleXMLElement $event */
        $event    = $retEvento[0];
        $cStat    = (string) ($event->cStat ?? '');
        $approved = $cStat === '101';

        if ($approved) {
            $sefazNfeProtocol->update(['status' => SefazNfeProtocol::STATUS_CANCELLED]);
        }

        return [
            'status'  => $approved ? 'cancelled' : 'denied',
            'cStat'   => $cStat,
            'message' => (string) ($event->xMotivo ?? ''),
        ];
    }

    private function extractNFeKey(SimpleXMLElement $xml): string
    {
        $infNFe = $xml->NFe->infNFe ?? null;
        $idAttr = $infNFe['Id'] ?? null;

        if ($idAttr) {
            $id = (string) $idAttr;

            return str_starts_with($id, 'NFe') ? substr($id, 3) : $id;
        }

        return '';
    }

    private function resolveCertificatePath(SefazConfig $sefazConfig): string
    {
        $certPath = $sefazConfig->certificate_path;

        if (! Str::startsWith($certPath, '/')) {
            $certPath = storage_path('app/sefaz/certificates/' . ltrim($certPath, '/'));
        }

        if (! file_exists($certPath)) {
            throw new \RuntimeException('Certificado A1 não encontrado em: ' . $certPath);
        }

        return $certPath;
    }

    private function calculateDV44(string $base): int
    {
        $weights = [2, 3, 4, 5, 6, 7, 8, 9];
        $sum     = 0;

        for ($i = 0; $i < 43; $i++) {
            $sum += (int) $base[$i] * $weights[$i % 8];
        }

        $dv = 11 - ($sum % 11);

        return $dv >= 10 ? 0 : $dv;
    }

    private function generateCancelKey(string $nfeKey, string $timestamp): string
    {
        return 'ID' . $nfeKey . '21' . $timestamp;
    }

    private function generateLoteId(): string
    {
        return str_pad((string) random_int(1, 999999999999999), 15, '0', STR_PAD_LEFT);
    }

    private function escapeXml(string $xml): string
    {
        return htmlspecialchars($xml, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function stateCnpj(SefazConfig $sefazConfig): string
    {
        return preg_replace('/\D/', '', $sefazConfig->tenant->cnpj ?? '');
    }

    private function stateIbgeCode(string $uf): string
    {
        $codes = [
            'AC' => '12', 'AL' => '27', 'AP' => '16', 'AM' => '13', 'BA' => '29',
            'CE' => '23', 'DF' => '53', 'ES' => '32', 'GO' => '52', 'MA' => '21',
            'MT' => '51', 'MS' => '50', 'MG' => '31', 'PA' => '15', 'PB' => '25',
            'PR' => '41', 'PE' => '26', 'PI' => '22', 'RJ' => '33', 'RN' => '24',
            'RS' => '43', 'RO' => '11', 'RR' => '14', 'SC' => '42', 'SP' => '35',
            'SE' => '28', 'TO' => '17',
        ];

        return $codes[strtoupper($uf)] ?? '35';
    }
}
