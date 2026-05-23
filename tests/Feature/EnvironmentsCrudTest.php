<?php

declare(strict_types=1);

use App\Livewire\Environments\EnvironmentsManager;
use App\Models\Environment;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $status = TenantStatus::where('name', 'Active')->first();

    $this->tenant = Tenant::factory()->create(['status_id' => $status->id]);

    $this->user = User::factory()->create(['tenant_id' => $this->tenant->id]);

    // Set tenant context
    app(\App\Support\TenantManager::class)->setTenant($this->tenant);
});

test('authenticated users can create an environment', function (): void {
    $this->actingAs($this->user);

    Livewire::test(EnvironmentsManager::class)
        ->set('slug', 'cozinha')
        ->set('description', 'Cozinha')
        ->call('save')
        ->assertHasNoErrors();

    expect(Environment::withoutGlobalScopes()->where('slug', 'cozinha')->exists())->toBeTrue();
});

test('authenticated users can read environments listing', function (): void {
    $this->actingAs($this->user);

    Environment::factory()->create([
        'tenant_id'   => $this->tenant->id,
        'slug'        => 'sala',
        'description' => 'Sala de Estar',
    ]);

    $component = Livewire::test(EnvironmentsManager::class);
    $component->assertSee('Sala de Estar');
});

test('authenticated users can update an environment', function (): void {
    $this->actingAs($this->user);

    $environment = Environment::factory()->create([
        'tenant_id'   => $this->tenant->id,
        'slug'        => 'quarto',
        'description' => 'Quarto',
    ]);

    Livewire::test(EnvironmentsManager::class)
        ->call('edit', $environment->id)
        ->assertSet('slug', 'quarto')
        ->assertSet('description', 'Quarto')
        ->set('description', 'Quarto Principal')
        ->call('save')
        ->assertHasNoErrors();

    expect($environment->fresh()->description)->toBe('Quarto Principal');
});

test('authenticated users can soft-delete an environment', function (): void {
    $this->actingAs($this->user);

    $environment = Environment::factory()->create([
        'tenant_id'   => $this->tenant->id,
        'slug'        => 'banheiro',
        'description' => 'Banheiro',
    ]);

    Livewire::test(EnvironmentsManager::class)
        ->call('delete', $environment->id);

    // Should not appear in normal listing
    expect(Environment::all()->contains($environment->id))->toBeFalse();

    // But should exist in DB with soft delete
    expect(Environment::withTrashed()->find($environment->id))->not->toBeNull();
    expect(Environment::withTrashed()->find($environment->id)->deleted_at)->not->toBeNull();
});

test('deleted environments are omitted from listings but historical links persist', function (): void {
    $this->actingAs($this->user);

    $env = Environment::factory()->create([
        'tenant_id'   => $this->tenant->id,
        'slug'        => 'escritorio',
        'description' => 'Escritório',
    ]);

    $env->delete();

    $component = Livewire::test(EnvironmentsManager::class);
    $component->assertDontSee('Escritório');

    // Confirm the record still exists in DB (historical link preserved)
    expect(Environment::withTrashed()->where('id', $env->id)->exists())->toBeTrue();
});

test('environment creation requires slug and description', function (): void {
    $this->actingAs($this->user);

    Livewire::test(EnvironmentsManager::class)
        ->call('save')
        ->assertHasErrors(['slug', 'description']);
});
