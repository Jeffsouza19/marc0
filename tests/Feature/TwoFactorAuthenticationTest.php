<?php

declare(strict_types = 1);

use App\Livewire\Auth\TwoFactorLogin;
use App\Livewire\Settings\UserProfile;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use App\Services\TwoFactorService;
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
    ]);
});

test('user profile settings allow initiating 2fa setup and generating secret', function (): void {
    $this->actingAs($this->user);

    Livewire::test(UserProfile::class)
        ->call('initiate2fa')
        ->assertSet('showing2faSetup', true)
        ->assertNotSet('twoFactorSecret', '')
        ->assertNotSet('qrCodeUrl', '');
});

test('enabling 2fa requires a correct TOTP code response', function (): void {
    $this->actingAs($this->user);

    $twoFactorService = app(TwoFactorService::class);
    $secret           = $twoFactorService->generateSecret();

    // Test with wrong code
    Livewire::test(UserProfile::class)
        ->set('showing2faSetup', true)
        ->set('twoFactorSecret', $secret)
        ->set('twoFactorCode', '000000') // Wrong code
        ->call('confirm2fa')
        ->assertHasErrors(['twoFactorCode']);

    expect($this->user->fresh()->two_factor_secret)->toBeNull();

    // Test with correct code
    $timeSlice   = (int) floor(time() / 30);
    $correctCode = $twoFactorService->calculateCode($secret, $timeSlice);

    Livewire::test(UserProfile::class)
        ->set('showing2faSetup', true)
        ->set('twoFactorSecret', $secret)
        ->set('twoFactorCode', $correctCode) // Correct code
        ->call('confirm2fa')
        ->assertHasNoErrors();

    expect($this->user->fresh()->two_factor_secret)->toBe($secret);
    expect($this->user->fresh()->two_factor_confirmed_at)->not->toBeNull();
});

test('logging in redirects to 2fa challenge when active, rejecting incorrect and accepting correct codes', function (): void {
    $twoFactorService = app(TwoFactorService::class);
    $secret           = $twoFactorService->generateSecret();

    // Enable 2FA for the user
    $this->user->update([
        'two_factor_secret'       => $secret,
        'two_factor_confirmed_at' => now(),
    ]);

    // Request magic link to trigger login flow
    $tokenString = Illuminate\Support\Str::random(64);
    App\Models\MagicLoginToken::create([
        'user_id'    => $this->user->id,
        'token'      => hash('sha256', $tokenString),
        'expires_at' => now()->addMinutes(15),
    ]);

    // Try logging in via magic link
    $response = $this->get('http://acme.localhost:8000/login/magic/' . $tokenString);

    // Should redirect to 2FA challenge page
    $response->assertRedirect('http://acme.localhost:8000/login/2fa');

    expect(session('auth.2fa.user_id'))->toBe($this->user->id);
    $this->assertGuest();

    // Try 2FA login challenge with incorrect code
    Livewire::withQueryParams(['tenant' => 'acme'])
        ->test(TwoFactorLogin::class, ['tenant' => 'acme'])
        ->set('code', '000000') // Wrong
        ->call('verify')
        ->assertHasErrors(['code']);

    $this->assertGuest();

    // Try with correct code
    $timeSlice   = (int) floor(time() / 30);
    $correctCode = $twoFactorService->calculateCode($secret, $timeSlice);

    Livewire::withQueryParams(['tenant' => 'acme'])
        ->test(TwoFactorLogin::class, ['tenant' => 'acme'])
        ->set('code', $correctCode) // Correct
        ->call('verify')
        ->assertHasNoErrors()
        ->assertRedirectToRoute('tenant.dashboard', ['tenant' => 'acme']);

    $this->assertAuthenticatedAs($this->user);
});
