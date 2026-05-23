<?php

declare(strict_types = 1);

use App\Livewire\Auth\MagicLinkRequest;
use App\Mail\MagicLinkMail;
use App\Models\MagicLoginToken;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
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

test('requesting a magic link sends an email containing the token', function (): void {
    Mail::fake();

    // Set hostname to tenant's subdomain so the request is routed correctly
    $this->get('http://acme.localhost:8000/login');

    Livewire::withQueryParams(['tenant' => 'acme'])
        ->test(MagicLinkRequest::class)
        ->set('email', 'owner@acme.com')
        ->call('send')
        ->assertSet('sent', true);

    Mail::assertSent(MagicLinkMail::class, function ($mail) {
        return $mail->hasTo($this->user->email);
    });

    // Check token was created
    $token = MagicLoginToken::where('user_id', $this->user->id)->first();
    expect($token)->not->toBeNull();
    expect($token->isUsed())->toBeFalse();
    expect($token->isExpired())->toBeFalse();
});

test('clicking the magic link authenticates the user and logs them in', function (): void {
    // Generate token
    $tokenString = Illuminate\Support\Str::random(64);
    $token       = MagicLoginToken::create([
        'user_id'    => $this->user->id,
        'token'      => hash('sha256', $tokenString),
        'expires_at' => now()->addMinutes(15),
    ]);

    $response = $this->get('http://acme.localhost:8000/login/magic/' . $tokenString);

    $response->assertRedirect('http://acme.localhost:8000/dashboard');
    $this->assertAuthenticatedAs($this->user);

    // Assert token is marked as used
    expect($token->fresh()->isUsed())->toBeTrue();
});

test('using an expired or double-accessed link fails to login and shows error', function (): void {
    // Test Expired Token
    $tokenString1 = Illuminate\Support\Str::random(64);
    $token1       = MagicLoginToken::create([
        'user_id'    => $this->user->id,
        'token'      => hash('sha256', $tokenString1),
        'expires_at' => now()->subMinutes(1), // Expired
    ]);

    $response1 = $this->get('http://acme.localhost:8000/login/magic/' . $tokenString1);
    $response1->assertRedirect('http://acme.localhost:8000/login');
    $this->assertGuest();

    // Test Already Used Token
    $tokenString2 = Illuminate\Support\Str::random(64);
    $token2       = MagicLoginToken::create([
        'user_id'    => $this->user->id,
        'token'      => hash('sha256', $tokenString2),
        'expires_at' => now()->addMinutes(15),
        'used_at'    => now()->subMinutes(5), // Already used
    ]);

    $response2 = $this->get('http://acme.localhost:8000/login/magic/' . $tokenString2);
    $response2->assertRedirect('http://acme.localhost:8000/login');
    $this->assertGuest();
});
