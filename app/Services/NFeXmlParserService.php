<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockMovementType;
use Illuminate\Support\Facades\DB;
use SimpleXMLElement;

/**
 * Parse a Brazilian NFS-e XML (Nota Fiscal de Serviço Eletrônica) or
 * NFS-e from suppliers, extract product lines, and reconcile them
 * with the product catalog via De-Para mapping.
 *
 * Also registers purchase StockMovements and optionally creates
 * AccountPayable entries.
 */
class NFeXmlParserService
{
    /**
     * @param  SimpleXMLElement|string  $xml  Raw XML string or SimpleXMLElement
     * @return array{
     *   nfe_number: string,
     *   series: string,
     *   issued_at: string,
     *   supplier_name: string,
     *   supplier_cnpj: string,
     *   supplier_ie: string,
     *   total: float,
     *   products: array<int, array{
     *     cProd: string,
     *     xProd: string,
     *     qCom: float,
     *     vUnCom: float,
     *     vProd: float,
     *     uCom: string
     *   }>
     * }
     * @throws \RuntimeException
     */
    public function parse(SimpleXMLElement|string $xml): array
    {
        if (is_string($xml)) {
            $xml = new SimpleXMLElement($xml, LIBXML_NOWARNING | LIBXML_NOERROR);
        }

        // Normalize namespaces
        $namespaces = $xml->getNamespaces(true);
        $xml->registerXPathNamespace('nfe', $namespaces[''] ?? 'http://www.portalfiscal.inf.br/nfe');

        $infNFe = $xml->NFe->infNFe;
        if (! $infNFe) {
            throw new \RuntimeException('Invalid NFe XML: infNFe not found.');
        }

        $ide       = $infNFe->ide;
        $emit      = $infNFe->emit;
        $total     = $infNFe->total->ICMSTot;
        $products  = [];

        foreach ($infNFe->det as $det) {
            $prod = $det->prod;
            $products[] = [
                'cProd'   => (string) $prod->cProd,
                'xProd'   => (string) $prod->xProd,
                'qCom'    => (float) $prod->qCom,
                'vUnCom'  => (float) $prod->vUnCom,
                'vProd'   => (float) $prod->vProd,
                'uCom'    => (string) $prod->uCom,
            ];
        }

        return [
            'nfe_number'     => (string) $ide->nNF,
            'series'         => (string) $ide->serie,
            'issued_at'      => (string) $infNFe->ide->dhEmi ?? $infNFe->ide->dEmi ?? now()->toIsoString(),
            'supplier_name'  => (string) $emit->xNome,
            'supplier_cnpj'  => (string) ($emit->CNPJ ?? $emit->CPF),
            'supplier_ie'    => (string) ($emit->IE ?? ''),
            'total'          => (float) $total->vNF,
            'products'       => $products,
        ];
    }

    /**
     * Register a De-Para (mapping) between a supplier product code (cProd from XML)
     * and an internal Product. The mapping is stored in the `product_mappings` table
     * (if that table exists) or can be held in a simple in-memory config.
     *
     * For now we use a simple approach: find by supplier reference in a JSON column
     * on Product, or fall back to fuzzy match on xProd name.
     *
     * @param  string  $supplierCnpj  CNPJ do emitente
     * @param  string  $supplierCode  Código do produto do fornecedor (cProd)
     * @param  int  $productId
     */
    public function registerMapping(string $supplierCnpj, string $supplierCode, int $productId): void
    {
        $product = Product::findOrFail($productId);
        $existing = $product->supplier_reference ? json_decode($product->supplier_reference, true) : [];

        $existing[$supplierCnpj] = [
            'code' => $supplierCode,
            'mapped_at' => now()->toIsoString(),
        ];

        $product->forceFill(['supplier_reference' => json_encode($existing)])->save();
    }

    /**
     * Given a parsed NFe data array, resolve each product line to an internal
     * Product using the De-Para mapping or fallback heuristics.
     *
     * Returns an array of resolved products with quantities and unit costs.
     *
     * @param  array  $parsed
     * @param  int  $tenantId
     * @return array<int, array{product: Product, qty: float, unit_cost: float}>
     * @throws \RuntimeException  se nenhum produto for encontrado
     */
    public function resolveProducts(array $parsed, int $tenantId): array
    {
        $resolved = [];

        foreach ($parsed['products'] as $line) {
            $product = $this->resolveSingleProduct($line, $parsed['supplier_cnpj'], $tenantId);

            $resolved[] = [
                'product'   => $product,
                'qty'       => $line['qCom'],
                'unit_cost' => $line['vUnCom'],
                'total'     => $line['vProd'],
                'uCom'      => $line['uCom'],
            ];
        }

        return $resolved;
    }

    /**
     * Find the internal Product for a single NFe product line.
     *
     * Strategy:
     *  1. Look for existing mapping by supplier CNPJ + supplier code (supplier_reference JSON)
     *  2. Fallback: match by supplier name (Supplier model) and product brand/xProd
     *
     * @param  array  $line
     * @param  string  $supplierCnpj
     * @param  int  $tenantId
     * @return Product
     * @throws \RuntimeException
     */
    protected function resolveSingleProduct(array $line, string $supplierCnpj, int $tenantId): Product
    {
        // Strategy 1: De-Para — scan all tenant products for matching supplier_reference
        $products = Product::where('tenant_id', $tenantId)->get();

        foreach ($products as $product) {
            $ref = $product->supplier_reference
                ? json_decode($product->supplier_reference, true)
                : [];

            if (isset($ref[$supplierCnpj]['code']) && $ref[$supplierCnpj]['code'] === $line['cProd']) {
                return $product;
            }
        }

        // Strategy 2: Match by supplier name (via Supplier model) + product brand
        $supplier = \App\Models\Supplier::where('tenant_id', $tenantId)
            ->where(function ($q) use ($line, $supplierCnpj): void {
                $q->where('cpf_cnpj', $supplierCnpj)
                    ->orWhere('name', 'like', '%' . substr($line['xProd'], 0, 20) . '%');
            })
            ->first();

        if ($supplier) {
            $product = $products->firstWhere('supplier_id', $supplier->id);
            if ($product) {
                return $product;
            }
        }

        // Strategy 3: Create a placeholder "unknown supplier product" — return first match by brand pattern
        $product = $products->firstWhere('brand', 'like', '%' . substr($line['xProd'], 0, 15) . '%');
        if ($product) {
            return $product;
        }

        throw new \RuntimeException(
            "Produto não encontrado na catalog: cProd={$line['cProd']}, xProd={$line['xProd']}. " .
            'Cadastre o producto primeiro ou configure o De-Para.'
        );
    }

    /**
     * Import an NFe XML string into the system:
     *  1. Parse XML
     *  2. Resolve products (or return unmapped list for De-Para UI)
     *  3. Create StockMovement entries (purchase type) for each resolved product
     *  4. Return a summary with mapped/unmapped line counts
     *
     * @param  string  $xmlContent  Raw XML string
     * @return array{parsed: array, resolved: array, unmapped: array, movements_created: int}
     * @throws \RuntimeException
     */
    public function import(string $xmlContent): array
    {
        $tenant = app(\App\Support\TenantManager::class)->getTenant();
        if (! $tenant) {
            throw new \RuntimeException('Tenant context not available for import.');
        }

        $parsed = $this->parse($xmlContent);
        $resolved = [];
        $unmapped = [];

        foreach ($parsed['products'] as $line) {
            try {
                $product = $this->resolveSingleProduct($line, $parsed['supplier_cnpj'], $tenant->id);
                $resolved[] = [
                    'product'   => $product,
                    'qty'       => $line['qCom'],
                    'unit_cost' => $line['vUnCom'],
                    'total'     => $line['vProd'],
                    'uCom'      => $line['uCom'],
                ];
            } catch (\RuntimeException) {
                $unmapped[] = $line;
            }
        }

        // Register purchase movements for resolved products
        $purchaseType = StockMovementType::where('name', 'purchase')->firstOrFail();
        $movementsCreated = 0;

        foreach ($resolved as $item) {
            try {
                app(StockMovementService::class)->record([
                    'product_id'             => $item['product']->id,
                    'stock_movement_type_id' => $purchaseType->id,
                    'quantity'              => (int) $item['qty'],
                    'unit_cost'             => (int) ($item['unit_cost'] * 100), // convert to cents
                    'notes'                 => 'Importação NFe ' . $parsed['nfe_number'],
                ]);
                $movementsCreated++;
            } catch (\RuntimeException $e) {
                // Log but don't fail the entire import
                report($e);
            }
        }

        return [
            'parsed'            => $parsed,
            'resolved'          => $resolved,
            'unmapped'          => $unmapped,
            'movements_created' => $movementsCreated,
        ];
    }
}