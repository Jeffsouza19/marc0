<?php

declare(strict_types = 1);

use App\Livewire\Components\OnboardingTour;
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
        'tenant_id'            => $this->tenant->id,
        'email'                => 'owner@acme.com',
        'onboarding_completed' => false,
    ]);
});

test('first dashboard request includes onboarding tour and displays it', function (): void {
    $this->actingAs($this->user);

    $response = $this->get('http://acme.localhost:8000/dashboard');
    $response->assertStatus(200);
    $response->assertSeeLivewire(OnboardingTour::class);

    // Livewire component asserts visible is true
    Livewire::test(OnboardingTour::class)
        ->assertSet('visible', true)
        ->assertSet('currentStep', 1);
});

test('skipping the tour sets the completion flag in the database and hides the tour', function (): void {
    $this->actingAs($this->user);

    Livewire::test(OnboardingTour::class)
        ->assertSet('visible', true)
        ->call('skip')
        ->assertSet('visible', false);

    // DB flag should be set to true
    expect($this->user->fresh()->onboarding_completed)->toBeTrue();

    // Subsequent mount should have visible set to false
    Livewire::test(OnboardingTour::class)
        ->assertSet('visible', false);
});
