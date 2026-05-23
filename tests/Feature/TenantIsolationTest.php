<?php

declare(strict_types = 1);

use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use App\Support\TenantManager;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $activeStatus = TenantStatus::where('name', 'Active')->first();

    $this->tenantA = Tenant::create([
        'name'      => 'Tenant A',
        'slug'      => 'tenant-a',
        'cnpj'      => '11.111.111/0001-11',
        'email'     => 'a@tenant.com',
        'phone'     => '1111111',
        'status_id' => $activeStatus->id,
    ]);

    $this->tenantB = Tenant::create([
        'name'      => 'Tenant B',
        'slug'      => 'tenant-b',
        'cnpj'      => '22.222.222/0001-22',
        'email'     => 'b@tenant.com',
        'phone'     => '2222222',
        'status_id' => $activeStatus->id,
    ]);
});

test('requests to tenant subdomain route correctly resolve the tenant', function (): void {
    $response = $this->get('http://tenant-a.localhost:8000/test-tenant-resolution');

    $response->assertStatus(200);

    expect($response->getContent())->toBe((string) $this->tenantA->id);
});

test('user queries are isolated', function (): void {
    // Create a user for Tenant A
    $userA = User::factory()->create([
        'tenant_id' => $this->tenantA->id,
        'email'     => 'user@tenant-a.com',
    ]);

    // Create a user for Tenant B
    $userB = User::factory()->create([
        'tenant_id' => $this->tenantB->id,
        'email'     => 'user@tenant-b.com',
    ]);

    // Set active tenant to Tenant A
    app(TenantManager::class)->setTenant($this->tenantA);

    // Query users
    $users = User::all();
    expect($users->count())->toBe(1);
    expect($users->first()->id)->toBe($userA->id);

    // Set active tenant to Tenant B
    app(TenantManager::class)->setTenant($this->tenantB);
    $users = User::all();
    expect($users->count())->toBe(1);
    expect($users->first()->id)->toBe($userB->id);

    // Clear tenant context (represents global query)
    app(TenantManager::class)->clear();
    $users = User::all();
    expect($users->count())->toBe(2);
});

test('attempts to access an unregistered tenant subdomain return a 404 error page', function (): void {
    $response = $this->get('http://non-existent.localhost:8000/test-tenant-resolution');
    $response->assertStatus(404);
});
