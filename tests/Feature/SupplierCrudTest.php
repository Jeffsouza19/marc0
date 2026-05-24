<?php

declare(strict_types = 1);

use App\Livewire\Suppliers\SuppliersManager;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->tenant = Tenant::factory()->create();
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);

    // Set tenant context
    app(TenantManager::class)->setTenant($this->tenant);
});

it('can list suppliers', function (): void {
    Supplier::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(SuppliersManager::class)
        ->assertStatus(200)
        ->assertViewHas('suppliers', function ($suppliers): bool {
            return count($suppliers) === 3;
        });
});

it('can create a supplier with an address', function (): void {
    $this->actingAs($this->user);

    Livewire::test(SuppliersManager::class)
        ->set('name', 'Test Supplier')
        ->set('phone', '123456789')
        ->set('email', 'test@supplier.com')
        ->set('cpf_cnpj', '12.345.678/0001-90')
        ->set('address.street', 'Supplier Street')
        ->set('address.number', '500')
        ->set('address.neighborhood', 'Industrial')
        ->set('address.city', 'Supply City')
        ->set('address.state', 'SC')
        ->set('address.zip_code', '88888-888')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('suppliers', [
        'name'      => 'Test Supplier',
        'tenant_id' => $this->tenant->id,
    ]);

    $supplier = Supplier::where('name', 'Test Supplier')->first();
    // Verify address exists
    $this->assertDatabaseHas('addresses', [
        'street'   => 'Supplier Street',
        'zip_code' => '88888-888',
    ]);
});

it('can update a supplier', function (): void {
    $supplier = Supplier::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(SuppliersManager::class)
        ->call('edit', $supplier->id)
        ->set('name', 'Updated Name')
        ->set('address.street', 'Updated Street')
        ->set('address.number', '1')
        ->set('address.neighborhood', 'Center')
        ->set('address.city', 'City')
        ->set('address.state', 'ST')
        ->set('address.zip_code', '00000-000')
        ->call('save')
        ->assertHasNoErrors();

    expect($supplier->refresh()->name)->toBe('Updated Name');
});

it('can delete a supplier', function (): void {
    $supplier = Supplier::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(SuppliersManager::class)
        ->call('delete', $supplier->id);

    $this->assertSoftDeleted('suppliers', ['id' => $supplier->id]);
});

it('validates supplier data', function (): void {
    $this->actingAs($this->user);

    Livewire::test(SuppliersManager::class)
        ->set('name', '')
        ->call('save')
        ->assertHasErrors(['name' => 'required']);
});
