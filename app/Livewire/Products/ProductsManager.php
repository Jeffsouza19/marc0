<?php

declare(strict_types = 1);

namespace App\Livewire\Products;

use App\Models\MeasurementUnit;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class ProductsManager extends Component
{
    use WithPagination;

    public string $slug = '';

    public string $brand = '';

    public string $purchasePrice = '';

    public string $suggestedSalePrice = '';

    public ?int $measurementUnitId = null;

    public ?int $supplierId = null;

    public string $minStock = '0';

    public ?int $editingId = null;

    /**
     * Create or update a product.
     */
    public function save(): void
    {
        $uniqueRule = Rule::unique('products', 'slug')
            ->where('brand', $this->brand)
            ->where('supplier_id', $this->supplierId)
            ->whereNull('deleted_at');

        if ($this->editingId) {
            $uniqueRule = $uniqueRule->ignore($this->editingId);
        }

        $this->validate([
            'slug'               => ['required', 'string', 'max:255', $uniqueRule],
            'brand'              => ['required', 'string', 'max:255'],
            'purchasePrice'      => ['required', 'numeric', 'min:0'],
            'suggestedSalePrice' => ['required', 'numeric', 'min:0'],
            'measurementUnitId'  => ['required', 'integer', 'exists:measurement_units,id'],
            'supplierId'         => ['required', 'integer', 'exists:suppliers,id'],
            'minStock'           => ['nullable', 'numeric', 'min:0'],
        ]);

        $data = [
            'slug'                 => $this->slug,
            'brand'                => $this->brand,
            'purchase_price'       => $this->purchasePrice,
            'suggested_sale_price' => $this->suggestedSalePrice,
            'measurement_unit_id'  => $this->measurementUnitId,
            'supplier_id'          => $this->supplierId,
            'min_stock'            => $this->minStock ?: 0,
        ];

        if ($this->editingId) {
            $product = Product::findOrFail($this->editingId);
            $product->update($data);
        } else {
            Product::create($data);
        }

        $this->resetForm();
    }

    /**
     * Load a product for editing.
     */
    public function edit(int $id): void
    {
        $product                  = Product::findOrFail($id);
        $this->editingId          = $id;
        $this->slug               = $product->slug;
        $this->brand              = $product->brand;
        $this->purchasePrice      = (string) $product->purchase_price;
        $this->suggestedSalePrice = (string) $product->suggested_sale_price;
        $this->measurementUnitId  = $product->measurement_unit_id;
        $this->supplierId         = $product->supplier_id;
        $this->minStock           = (string) $product->min_stock;
    }

    /**
     * Soft-delete a product.
     */
    public function delete(int $id): void
    {
        Product::findOrFail($id)->delete();
        $this->resetForm();
    }

    /**
     * Reset the form fields.
     */
    public function resetForm(): void
    {
        $this->slug               = '';
        $this->brand              = '';
        $this->purchasePrice      = '';
        $this->suggestedSalePrice = '';
        $this->measurementUnitId  = null;
        $this->supplierId         = null;
        $this->minStock           = '0';
        $this->editingId          = null;
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.products.products-manager', [
            'products' => Product::with(['supplier', 'measurementUnit'])
                ->paginate(10)
                ->onEachSide(1)
                ->through(function ($products): Product {
                    $products->supplier_name         = $products->supplier?->name;
                    $products->measurement_unit_name = $products->measurementUnit?->name . ' (' . $products->measurementUnit?->abbreviation . ')';

                    return $products;
                }),
            'suppliers'        => Supplier::all(),
            'measurementUnits' => MeasurementUnit::all(),
        ]);
    }
}
