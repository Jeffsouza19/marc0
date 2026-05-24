<?php

declare(strict_types = 1);

use App\Livewire\MeasurementUnits\MeasurementUnitsManager;
use App\Models\MeasurementUnit;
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

it('can list measurement units', function (): void {
    MeasurementUnit::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(MeasurementUnitsManager::class)
        ->assertStatus(200)
        ->assertViewHas('units', function ($units): bool {
            return count($units) === 3;
        });
});

it('can create a measurement unit', function (): void {
    $this->actingAs($this->user);

    Livewire::test(MeasurementUnitsManager::class)
        ->set('name', 'Centímetros')
        ->set('abbreviation', 'cm')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('measurement_units', [
        'name'         => 'Centímetros',
        'abbreviation' => 'cm',
        'tenant_id'    => $this->tenant->id,
    ]);
});

it('can update a measurement unit', function (): void {
    $unit = MeasurementUnit::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(MeasurementUnitsManager::class)
        ->call('edit', $unit->id)
        ->set('name', 'Updated Name')
        ->call('save')
        ->assertHasNoErrors();

    expect($unit->refresh()->name)->toBe('Updated Name');
});

it('can delete a measurement unit', function (): void {
    $unit = MeasurementUnit::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(MeasurementUnitsManager::class)
        ->call('delete', $unit->id);

    $this->assertSoftDeleted('measurement_units', ['id' => $unit->id]);
});
