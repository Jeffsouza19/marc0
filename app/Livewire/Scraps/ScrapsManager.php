<?php

declare(strict_types = 1);

namespace App\Livewire\Scraps;

use App\Models\Scrap;
use App\Models\ScrapStatus;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ScrapsManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';

    public ?int $filterStatusId = null;

    // Form fields
    public ?int $editingId = null;

    public ?int $productId = null;

    public ?int $scrapStatusId = null;

    public float | string $width = '';

    public float | string $height = '';

    public float | string $area = '';

    public float | string $thickness = '';

    public int $quantity = 1;

    public float | string $unitCost = '';

    public float | string $salePrice = '';

    public string $materialDescription = '';

    public string $notes = '';

    public function render(): Factory | View
    {
        $builder = Scrap::query()
            ->with(['product', 'scrapStatus', 'user'])
            ->when($this->search, fn ($q) => $q
                ->where('material_description', 'like', sprintf('%%%s%%', $this->search))
                ->orWhere('notes', 'like', sprintf('%%%s%%', $this->search)))
            ->when($this->filterStatusId, fn ($q) => $q
                ->where('scrap_status_id', $this->filterStatusId));

        $lengthAwarePaginator = $builder->orderByDesc('created_at')->paginate(20);

        return view('livewire.scraps.scraps-manager', [
            'scraps'         => $lengthAwarePaginator,
            'scrapStatuses'  => ScrapStatus::all(),
            'availableCount' => Scrap::where(
                'scrap_status_id',
                ScrapStatus::where('name', 'Available')->first()?->id
            )->count(),
            'reservedCount' => Scrap::where(
                'scrap_status_id',
                ScrapStatus::where('name', 'Reserved')->first()?->id
            )->count(),
            'totalArea' => Scrap::where(
                'scrap_status_id',
                ScrapStatus::where('name', 'Available')->first()?->id
            )
                ->sum('area') ?? 0,
        ]);
    }

    public function save(): void
    {
        $this->validate($this->rules());

        // Auto-compute area if width+height provided
        $area = $this->area;

        if ($this->width && $this->height && ! $area) {
            $area = round(($this->width * $this->height) / 10_000, 4);
        }

        $data = [
            'tenant_id'            => app(\App\Support\TenantManager::class)->getTenantId(),
            'product_id'           => $this->productId,
            'scrap_status_id'      => $this->scrapStatusId,
            'width'                => $this->width ?: null,
            'height'               => $this->height ?: null,
            'area'                 => $area ?: null,
            'thickness'            => $this->thickness ?: null,
            'quantity'             => $this->quantity,
            'unit_cost'            => $this->unitCost ?: null,
            'sale_price'           => $this->salePrice ?: null,
            'material_description' => $this->materialDescription,
            'notes'                => $this->notes ?: null,
        ];

        DB::transaction(function () use ($data): void {
            if ($this->editingId) {
                Scrap::findOrFail($this->editingId)->update($data);
            } else {
                $data['user_id'] = auth()->id();
                Scrap::create($data);
            }
        });

        $this->resetForm();
        $this->dispatch('saved');
    }

    public function edit(Scrap $scrap): void
    {
        $this->editingId           = $scrap->id;
        $this->productId           = $scrap->product_id;
        $this->scrapStatusId       = $scrap->scrap_status_id;
        $this->width               = $scrap->width ?? '';
        $this->height              = $scrap->height ?? '';
        $this->area                = $scrap->area ?? '';
        $this->thickness           = $scrap->thickness ?? '';
        $this->quantity            = $scrap->quantity;
        $this->unitCost            = $scrap->unit_cost ?? '';
        $this->salePrice           = $scrap->sale_price ?? '';
        $this->materialDescription = $scrap->material_description ?? '';
        $this->notes               = $scrap->notes ?? '';
    }

    public function discard(int $scrapId): void
    {
        $scrap = Scrap::findOrFail($scrapId);
        $scrap->discard();

        $this->dispatch('scraps-updated');
    }

    public function reserve(int $scrapId): void
    {
        $scrap = Scrap::findOrFail($scrapId);
        $scrap->reserve();

        $this->dispatch('scraps-updated');
    }

    public function release(int $scrapId): void
    {
        $scrap = Scrap::findOrFail($scrapId);
        $scrap->release();

        $this->dispatch('scraps-updated');
    }

    public function resetForm(): void
    {
        $this->editingId           = null;
        $this->productId           = null;
        $this->scrapStatusId       = null;
        $this->width               = '';
        $this->height              = '';
        $this->area                = '';
        $this->thickness           = '';
        $this->quantity            = 1;
        $this->unitCost            = '';
        $this->salePrice           = '';
        $this->materialDescription = '';
        $this->notes               = '';
    }

    protected function rules(): array
    {
        return [
            'scrapStatusId'       => ['nullable', 'integer', 'exists:scrap_statuses,id'],
            'productId'           => ['nullable', 'integer', 'exists:products,id'],
            'width'               => ['nullable', 'numeric', 'min:0'],
            'height'              => ['nullable', 'numeric', 'min:0'],
            'area'                => ['nullable', 'numeric', 'min:0'],
            'thickness'           => ['nullable', 'numeric', 'min:0'],
            'quantity'            => ['required', 'integer', 'min:1'],
            'unitCost'            => ['nullable', 'numeric', 'min:0'],
            'salePrice'           => ['nullable', 'numeric', 'min:0'],
            'materialDescription' => ['nullable', 'string', 'max:255'],
            'notes'               => ['nullable', 'string', 'max:1000'],
        ];
    }
}
