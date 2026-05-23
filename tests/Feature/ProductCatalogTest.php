<?php

declare(strict_types=1);

use App\Livewire\Products\ProductsManager;
use App\Models\MeasurementUnit;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $status       = TenantStatus::where('name', 'Active')->first();
    $this->tenant = Tenant::factory()->create(['status_id' => $status->id]);
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);

    app(\App\Support\TenantManager::class)->setTenant($this->tenant);

    $this->unit     = MeasurementUnit::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->supplier = Supplier::factory()->create(['tenant_id' => $this->tenant->id]);
});

test('product creation succeeds with valid data', function (): void {
    $this->actingAs($this->user);

    Livewire::test(ProductsManager::class)
        ->set('slug', 'mdf-15mm')
        ->set('brand', 'Arauco')
        ->set('purchasePrice', '120.00')
        ->set('suggestedSalePrice', '200.00')
        ->set('measurementUnitId', $this->unit->id)
        ->set('supplierId', $this->supplier->id)
        ->set('minStock', '5')
        ->call('save')
        ->assertHasNoErrors();

    expect(Product::withoutGlobalScopes()->where('slug', 'mdf-15mm')->exists())->toBeTrue();
});

test('product creation fails when unique composite constraint is violated', function (): void {
    $this->actingAs($this->user);

    Product::factory()->create([
        'tenant_id'            => $this->tenant->id,
        'slug'                 => 'mdf-15mm',
        'brand'                => 'Arauco',
        'measurement_unit_id'  => $this->unit->id,
        'supplier_id'          => $this->supplier->id,
        'purchase_price'       => 120.00,
        'suggested_sale_price' => 200.00,
    ]);

    Livewire::test(ProductsManager::class)
        ->set('slug', 'mdf-15mm')
        ->set('brand', 'Arauco')
        ->set('purchasePrice', '130.00')
        ->set('suggestedSalePrice', '210.00')
        ->set('measurementUnitId', $this->unit->id)
        ->set('supplierId', $this->supplier->id)
        ->call('save')
        ->assertHasErrors(['slug']);
});

test('same slug and brand with different supplier does not violate unique constraint', function (): void {
    $this->actingAs($this->user);

    $otherSupplier = Supplier::factory()->create(['tenant_id' => $this->tenant->id]);

    Product::factory()->create([
        'tenant_id'            => $this->tenant->id,
        'slug'                 => 'mdf-15mm',
        'brand'                => 'Arauco',
        'measurement_unit_id'  => $this->unit->id,
        'supplier_id'          => $this->supplier->id,
        'purchase_price'       => 120.00,
        'suggested_sale_price' => 200.00,
    ]);

    Livewire::test(ProductsManager::class)
        ->set('slug', 'mdf-15mm')
        ->set('brand', 'Arauco')
        ->set('purchasePrice', '125.00')
        ->set('suggestedSalePrice', '205.00')
        ->set('measurementUnitId', $this->unit->id)
        ->set('supplierId', $otherSupplier->id)
        ->call('save')
        ->assertHasNoErrors();

    expect(Product::withoutGlobalScopes()->where('slug', 'mdf-15mm')->count())->toBe(2);
});

test('editing product prices and updating supplier associations', function (): void {
    $this->actingAs($this->user);

    $product = Product::factory()->create([
        'tenant_id'            => $this->tenant->id,
        'slug'                 => 'granito-preto',
        'brand'                => 'MarmorTech',
        'measurement_unit_id'  => $this->unit->id,
        'supplier_id'          => $this->supplier->id,
        'purchase_price'       => 350.00,
        'suggested_sale_price' => 700.00,
    ]);

    $newSupplier = Supplier::factory()->create(['tenant_id' => $this->tenant->id]);

    Livewire::test(ProductsManager::class)
        ->call('edit', $product->id)
        ->assertSet('slug', 'granito-preto')
        ->assertSet('purchasePrice', '350')
        ->set('purchasePrice', '400.00')
        ->set('suggestedSalePrice', '800.00')
        ->set('supplierId', $newSupplier->id)
        ->call('save')
        ->assertHasNoErrors();

    $updated = $product->fresh();
    expect((float) $updated->purchase_price)->toBe(400.0);
    expect((float) $updated->suggested_sale_price)->toBe(800.0);
    expect($updated->supplier_id)->toBe($newSupplier->id);
});

test('product creation requires slug, brand, price, unit and supplier', function (): void {
    $this->actingAs($this->user);

    Livewire::test(ProductsManager::class)
        ->call('save')
        ->assertHasErrors(['slug', 'brand', 'purchasePrice', 'suggestedSalePrice', 'measurementUnitId', 'supplierId']);
});

test('soft-deleted product is excluded from listing', function (): void {
    $this->actingAs($this->user);

    $product = Product::factory()->create([
        'tenant_id'            => $this->tenant->id,
        'slug'                 => 'produto-deletado',
        'brand'                => 'Marca',
        'measurement_unit_id'  => $this->unit->id,
        'supplier_id'          => $this->supplier->id,
        'purchase_price'       => 100.00,
        'suggested_sale_price' => 200.00,
    ]);

    Livewire::test(ProductsManager::class)
        ->call('delete', $product->id);

    expect(Product::withoutGlobalScopes()->withTrashed()->find($product->id))->not->toBeNull();
    expect(Product::withoutGlobalScopes()->find($product->id))->toBeNull();
});
