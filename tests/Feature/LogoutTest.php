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
        'name'      => 'Acme Woodwork',
        'slug'      => 'acme',
        'cnpj'      => '12.345.678/0001-90',
        'email'     => 'acme@test.com',
        'phone'     => '1234567890',
        'status_id' => $activeStatus->id,
    ]);

    $this->user = User::factory()->create([
        'tenant_id' => $this->tenant->id,
        'email'     => 'owner@acme.com',
    ]);
});

test('authenticated user can logout', function (): void {
    $this->actingAs($this->user);

    $response = $this->post('http://acme.localhost:8000/logout');

    $response->assertRedirect('http://acme.localhost:8000/login');
    $this->assertGuest();
});
