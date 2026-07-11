<?php

declare(strict_types = 1);

use App\Livewire\Auth\Login;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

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
        'password'  => bcrypt('password'),
    ]);
});

test('login page renders successfully', function (): void {
    $this->get('http://acme.localhost:8000/login')->assertStatus(200);
});

test('can authenticate with valid credentials', function (): void {
    $this->get('http://acme.localhost:8000/login');

    Livewire::withQueryParams(['tenant' => 'acme'])
        ->test(Login::class)
        ->set('email', 'owner@acme.com')
        ->set('password', 'password')
        ->call('authenticate')
        ->assertRedirect('http://acme.localhost:8000/dashboard');

    $this->assertAuthenticatedAs($this->user);
});

test('cannot authenticate with invalid credentials', function (): void {
    $this->get('http://acme.localhost:8000/login');

    Livewire::withQueryParams(['tenant' => 'acme'])
        ->test(Login::class)
        ->set('email', 'owner@acme.com')
        ->set('password', 'wrongpassword')
        ->call('authenticate')
        ->assertHasErrors(['email']);

    $this->assertGuest();
});
