<?php

declare(strict_types = 1);

namespace App\Livewire\NFe;

use App\Models\Product;
use App\Models\Supplier;
use App\Services\NFeXmlParserService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class NFeImportManager extends Component
{
    use WithFileUploads;

    public TemporaryUploadedFile | null $xmlFile = null;

    // Parsed results
    public array $parsed = [];

    public array $resolved = [];

    public array $unmapped = [];

    // De-Para state: supplier_code => product_id
    public array $mappings = [];

    public bool $showMappingModal = false;

    public int $mappingIndex = -1;

    // Step tracker
    public int $step = 1; // 1=upload, 2=review, 3=mapping, 4=result

    public function render(): Factory | View
    {
        return view('livewire.nfe.nfe-import-manager', [
            'suppliers' => Supplier::with('products')->get(),
            'products'  => Product::all(),
        ]);
    }

    public function importXml(): void
    {
        $this->validate(['xmlFile' => 'required|file|mimes:xml,txt|max:10240']); // 10MB max

        $content             = file_get_contents($this->xmlFile->getRealPath());
        $nFeXmlParserService = app(NFeXmlParserService::class);

        try {
            $result = $nFeXmlParserService->import($content);

            $this->parsed   = $result['parsed'];
            $this->resolved = $result['resolved'];
            $this->unmapped = $result['unmapped'];
            $this->step     = 2;
        } catch (\RuntimeException $runtimeException) {
            $this->addError('xmlFile', $runtimeException->getMessage());
        }
    }

    public function openMappingModal(int $index): void
    {
        $this->mappingIndex     = $index;
        $this->mappings[$index] = $this->mappings[$index] ?? null;
        $this->showMappingModal = true;
    }

    public function saveMapping(): void
    {
        if ($this->mappingIndex < 0 || ! isset($this->unmapped[$this->mappingIndex])) {
            return;
        }

        $line      = $this->unmapped[$this->mappingIndex];
        $productId = (int) ($this->mappings[$this->mappingIndex] ?? 0);

        if ($productId <= 0) {
            $this->addError('mappings.' . $this->mappingIndex, 'Selecione um produto válido.');

            return;
        }

        $product             = Product::findOrFail($productId);
        $nFeXmlParserService = app(NFeXmlParserService::class);

        $nFeXmlParserService->registerMapping(
            supplierCnpj: $this->parsed['supplier_cnpj'],
            supplierCode: $line['cProd'],
            productId: $product->id
        );

        // Re-import with mapping now available
        $content = file_get_contents($this->xmlFile->getRealPath());
        $result  = app(NFeXmlParserService::class)->import($content);

        $this->parsed           = $result['parsed'];
        $this->resolved         = $result['resolved'];
        $this->unmapped         = $result['unmapped'];
        $this->showMappingModal = false;
        $this->mappingIndex     = -1;

        $this->dispatch('mapping-saved');
    }

    public function skipAndImport(): void
    {
        $this->step = 4;

        $this->dispatch('import-complete', [
            'total'    => count($this->parsed['products'] ?? []),
            'resolved' => count($this->resolved),
            'unmapped' => count($this->unmapped),
        ]);
    }

    public function resetImport(): void
    {
        $this->xmlFile  = null;
        $this->parsed   = [];
        $this->resolved = [];
        $this->unmapped = [];
        $this->mappings = [];
        $this->step     = 1;
    }

    protected function rules(): array
    {
        return [
            'xmlFile' => 'required|file|mimes:xml,txt|max:10240',
        ];
    }
}
