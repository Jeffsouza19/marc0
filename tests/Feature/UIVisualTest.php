<?php

declare(strict_types = 1);

use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $activeStatus = TenantStatus::where('name', 'Active')->first();

    $this->tenant = Tenant::create([
        'name'      => 'Marc0 Industrial',
        'slug'      => 'marc0-industrial',
        'cnpj'      => '11.111.111/0001-11',
        'email'     => 'admin@marc0.com',
        'phone'     => '1111111',
        'status_id' => $activeStatus->id,
    ]);

    $this->user = User::factory()->create([
        'tenant_id' => $this->tenant->id,
        'name'      => 'Admin User',
    ]);
});

test('sidebar contains the new branding elements', function (): void {
    $this->actingAs($this->user);
    $response = $this->get("http://marc0-industrial.localhost/dashboard");

    $response->assertStatus(200);
    $response->assertSee('Glass Edition v2.4');
    $response->assertSee('Marc0 Industrial');
    $response->assertSee('bg-gradient-to-tr from-indigo-500 to-purple-600');
});

test('sidebar contains lucide icons', function (): void {
    $this->actingAs($this->user);
    $response = $this->get("http://marc0-industrial.localhost/dashboard");

    $response->assertStatus(200);
    $response->assertSee('data-lucide="layout-dashboard"', false);
    $response->assertSee('data-lucide="factory"', false);
});

test('header contains the new global search bar', function (): void {
    $this->actingAs($this->user);
    $response = $this->get("http://marc0-industrial.localhost/dashboard");

    $response->assertStatus(200);
    $response->assertSee('data-lucide="search"', false);
    $response->assertSee('Pesquisar...');
    $response->assertSee('focus-within:border-indigo-400');
});
