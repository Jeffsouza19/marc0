<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\ScrapStatus;
use App\Models\StockMovementType;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use App\Services\NFeXmlParserService;
use App\Services\StockMovementService;
use App\Support\TenantManager;
use Database\Seeders\ScrapStatusSeeder;
use Database\Seeders\TenancyLookupSeeder;
use Database\Seeders\StockMovementTypeSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $this->seed(ScrapStatusSeeder::class);
    $this->seed(StockMovementTypeSeeder::class);

    $this->status = TenantStatus::where('name', 'Active')->first();
    $this->tenant = Tenant::factory()->create(['status_id' => $this->status->id]);
    $this->user = User::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->supplier = Supplier::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->product = Product::factory()->create([
        'tenant_id'  => $this->tenant->id,
        'supplier_id' => $this->supplier->id,
        'brand'      => 'Mármore Carrara',
    ]);

    app(TenantManager::class)->setTenant($this->tenant);
});

describe('NFeXmlParserService — parse()', function (): void {

    #[Test]
    public function it_parses_valid_nfe_xml(): void
    {
        $xml = <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <nfeProc versao="2.00">
            <NFe>
                <infNFe versao="2.00" Id="NFe35200112345678000141550010000123451234567890">
                    <ide>
                        <cNF>12345</cNF>
                        <nNF>1234</nNF>
                        <serie>1</serie>
                        <dhEmi>2026-01-15T10:00:00-03:00</dhEmi>
                    </ide>
                    <emit>
                        <xNome>Fornecedor de Mármores Ltda</xNome>
                        <CNPJ>12345678000141</CNPJ>
                        <IE>123456789</IE>
                    </emit>
                    <total>
                        <ICMSTot>
                            <vNF>1000.00</vNF>
                        </ICMSTot>
                    </total>
                    <det nItem="1">
                        <prod>
                            <cProd>CARRARA001</cProd>
                            <xProd>Mármore Carrara Branco 2cm</xProd>
                            <qCom>5.0000</qCom>
                            <vUnCom>200.00</vUnCom>
                            <vProd>1000.00</vProd>
                            <uCom>M2</uCom>
                        </prod>
                    </det>
                </infNFe>
            </NFe>
        </nfeProc>
        XML;

        $result = app(NFeXmlParserService::class)->parse($xml);

        expect($result['nfe_number'])->toBe('1234')
            and $result['series']->toBe('1')
            and $result['supplier_name']->toBe('Fornecedor de Mármores Ltda')
            and $result['supplier_cnpj']->toBe('12345678000141')
            and $result['total']->toBe(1000.00)
            and count($result['products'])->toBe(1)
            and $result['products'][0]['cProd']->toBe('CARRARA001')
            and $result['products'][0]['xProd']->toBe('Mármore Carrara Branco 2cm')
            and $result['products'][0]['qCom']->toBe(5.0);
    }

    #[Test]
    public function it_throws_on_invalid_xml(): void
    {
        $badXml = '<?xml version="1.0"?><root><not-nfe/></root>';

        expect(fn () => app(NFeXmlParserService::class)->parse($badXml))
            ->toThrow(\RuntimeException::class, 'Invalid NFe XML');
    });

    #[Test]
    public function it_parses_multiple_product_lines(): void
    {
        $xml = <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <nfeProc versao="2.00">
            <NFe>
                <infNFe versao="2.00">
                    <ide><nNF>567</nNF><serie>1</serie></ide>
                    <emit><xNome>Fornec</xNome><CNPJ>00000000000000</CNPJ></emit>
                    <total><ICMSTot><vNF>500.00</vNF></ICMSTot></total>
                    <det nItem="1">
                        <prod><cProd>P1</cProd><xProd>Produto A</xProd><qCom>2</qCom><vUnCom>100</vUnCom><vProd>200</vProd><uCom>UN</uCom></prod>
                    </det>
                    <det nItem="2">
                        <prod><cProd>P2</cProd><xProd>Produto B</xProd><qCom>3</qCom><vUnCom>100</vUnCom><vProd>300</vProd><uCom>UN</uCom></prod>
                    </det>
                </infNFe>
            </NFe>
        </nfeProc>
        XML;

        $result = app(NFeXmlParserService::class)->parse($xml);

        expect(count($result['products']))->toBe(2)
            and $result['products'][0]['cProd']->toBe('P1')
            and $result['products'][1]['cProd']->toBe('P2');
    }
});

describe('NFeXmlParserService — resolveProducts()', function (): void {

    #[Test]
    public function it_resolves_product_via_supplier_reference_mapping(): void
    {
        // Map the supplier's cProd to our internal product
        $supplierRef = json_encode([
            '00000000000000' => ['code' => 'CARRARA001', 'mapped_at' => now()->toIsoString()],
        ]);

        $this->product->forceFill(['supplier_reference' => $supplierRef])->save();

        $parsed = [
            'nfe_number'    => '1',
            'series'       => '1',
            'supplier_name' => 'Test',
            'supplier_cnpj' => '00000000000000',
            'total'        => 1000,
            'products'     => [
                ['cProd' => 'CARRARA001', 'xProd' => 'Mármore Carrara', 'qCom' => 5, 'vUnCom' => 200, 'vProd' => 1000, 'uCom' => 'M2'],
            ],
        ];

        $resolved = app(NFeXmlParserService::class)->resolveProducts($parsed, $this->tenant->id);

        expect(count($resolved))->toBe(1)
            and $resolved[0]['product']->id->toBe($this->product->id)
            and $resolved[0]['qty']->toBe(5)
            and $resolved[0]['unit_cost']->toBe(200);
    });

    #[Test]
    public function it_throws_when_product_not_found_and_no_mapping(): void
    {
        $parsed = [
            'nfe_number'    => '1',
            'series'       => '1',
            'supplier_name' => 'Unknown Supplier',
            'supplier_cnpj' => '99999999999999',
            'total'        => 500,
            'products'     => [
                ['cProd' => 'UNKNOWN-CODE', 'xProd' => 'Some Unknown Material', 'qCom' => 1, 'vUnCom' => 100, 'vProd' => 100, 'uCom' => 'UN'],
            ],
        ];

        expect(fn () => app(NFeXmlParserService::class)->resolveProducts($parsed, $this->tenant->id))
            ->toThrow(\RuntimeException::class, 'Produto não encontrado na catalog');
    });
});

describe('NFeXmlParserService — import()', function (): void {

    #[Test]
    public function it_imports_xml_and_creates_stock_movements(): void
    {
        // First register a mapping so the product resolves
        $supplierRef = json_encode([
            '00000000000000' => ['code' => 'CARRARA001', 'mapped_at' => now()->toIsoString()],
        ]);
        $this->product->forceFill(['supplier_reference' => $supplierRef])->save();

        $xml = <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <nfeProc versao="2.00">
            <NFe>
                <infNFe versao="2.00">
                    <ide><nNF>999</nNF><serie>1</serie></ide>
                    <emit><xNome>Fornec</xNome><CNPJ>00000000000000</CNPJ></emit>
                    <total><ICMSTot><vNF>1000.00</vNF></ICMSTot></total>
                    <det nItem="1">
                        <prod><cProd>CARRARA001</cProd><xProd>Mármore Carrara</xProd><qCom>5</qCom><vUnCom>200.00</vUnCom><vProd>1000.00</vProd><uCom>M2</uCom></prod>
                    </det>
                </infNFe>
            </NFe>
        </nfeProc>
        XML;

        $result = app(NFeXmlParserService::class)->import($xml);

        expect($result['movements_created'])->toBe(1)
            and count($result['resolved'])->toBe(1)
            and count($result['unmapped'])->toBe(0)
            and $this->product->refresh()->current_stock->toBe(5);
    }

    #[Test]
    public function it_reports_unmapped_products(): void
    {
        $xml = <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <nfeProc versao="2.00">
            <NFe>
                <infNFe versao="2.00">
                    <ide><nNF>1</nNF><serie>1</serie></ide>
                    <emit><xNome>Fornec</xNome><CNPJ>99999999999999</CNPJ></emit>
                    <total><ICMSTot><vNF>100.00</vNF></ICMSTot></total>
                    <det nItem="1">
                        <prod><cProd>UNKNOWN-CODE</cProd><xProd>Unknown Stone</xProd><qCom>1</qCom><vUnCom>100.00</vUnCom><vProd>100.00</vProd><uCom>UN</uCom></prod>
                    </det>
                </infNFe>
            </NFe>
        </nfeProc>
        XML;

        $result = app(NFeXmlParserService::class)->import($xml);

        expect(count($result['unmapped']))->toBe(1)
            and $result['unmapped'][0]['cProd']->toBe('UNKNOWN-CODE')
            and $result['movements_created']->toBe(0);
    }

    #[Test]
    public function it_throws_without_tenant_context(): void
    {
        app(TenantManager::class)->clear();

        expect(fn () => app(NFeXmlParserService::class)->import('<xml/>'))
            ->toThrow(\RuntimeException::class, 'Tenant context not available');
    });
});