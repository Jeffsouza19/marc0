<?php

declare(strict_types = 1);

use App\Livewire\Auth\TenantRegistration;
use App\Mail\WelcomeTenantMail;
use App\Models\Tenant;
use App\Models\TenantSubscription;
use App\Models\User;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
});

test('visitor can fill registration form and is redirected to checkout', function (): void {
    Livewire::test(TenantRegistration::class)
        ->set('name', 'John Doe')
        ->set('email', 'john@company.com')
        ->set('phone', '1234567890')
        ->set('cnpj', '00.000.000/0001-91') // Valid CNPJ format
        ->set('slug', 'my-shop')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirectToRoute('central.checkout');

    expect(session('registration_details'))->toEqual([
        'name'  => 'John Doe',
        'email' => 'john@company.com',
        'phone' => '1234567890',
        'cnpj'  => '00.000.000/0001-91',
        'slug'  => 'my-shop',
    ]);
});

test('registration validates duplicate slug and invalid email formats', function (): void {
    // Seed an existing tenant with the slug 'my-shop'
    $activeStatus = App\Models\TenantStatus::where('name', 'Active')->first();
    Tenant::create([
        'name'      => 'Existing Shop',
        'slug'      => 'my-shop',
        'cnpj'      => '00.000.000/0001-91',
        'email'     => 'existing@shop.com',
        'phone'     => '99999999',
        'status_id' => $activeStatus->id,
    ]);

    // Test duplicate slug
    Livewire::test(TenantRegistration::class)
        ->set('name', 'John Doe')
        ->set('email', 'john@company.com')
        ->set('phone', '1234567890')
        ->set('cnpj', '00.000.000/0001-91')
        ->set('slug', 'my-shop') // Duplicate slug
        ->call('register')
        ->assertHasErrors(['slug' => 'unique']);

    // Test invalid email
    Livewire::test(TenantRegistration::class)
        ->set('name', 'John Doe')
        ->set('email', 'invalid-email') // Invalid email format
        ->set('phone', '1234567890')
        ->set('cnpj', '00.000.000/0001-91')
        ->set('slug', 'other-shop')
        ->call('register')
        ->assertHasErrors(['email' => 'email']);
});

test('processing checkout provisions the tenant, subscription, owner user, and sends welcome email', function (): void {
    Mail::fake();

    session([
        'registration_details' => [
            'name'  => 'John Doe',
            'email' => 'john@company.com',
            'phone' => '1234567890',
            'cnpj'  => '00.000.000/0001-91',
            'slug'  => 'my-shop',
        ],
    ]);

    $response = $this->post(route('central.checkout.process'));

    $response->assertRedirectToRoute('central.checkout.success');

    // Assert Tenant created
    $tenant = Tenant::where('slug', 'my-shop')->first();
    expect($tenant)->not->toBeNull();
    expect($tenant->name)->toBe('John Doe Operations');

    // Assert Subscription created
    $subscription = TenantSubscription::where('tenant_id', $tenant->id)->first();
    expect($subscription)->not->toBeNull();
    expect($subscription->plan->name)->toBe('Standard');

    // Assert Owner User created
    $user = User::where('tenant_id', $tenant->id)->where('email', 'john@company.com')->first();
    expect($user)->not->toBeNull();
    expect($user->name)->toBe('John Doe');

    // Assert welcome email sent
    Mail::assertSent(WelcomeTenantMail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
});
