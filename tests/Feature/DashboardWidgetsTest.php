<?php

declare(strict_types = 1);

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('saves and loads custom user widget selections', function (): void {
    $tenant = Tenant::factory()->create(['slug' => 'widget-tenant']);
    $user   = User::factory()->create(['tenant_id' => $tenant->id]);

    $widgets = ['Operational', 'Sales', 'Financial', 'WhatsApp'];

    $response = $this->actingAs($user)
        ->postJson("http://widget-tenant.localhost/settings/dashboard/widgets", [
            'widgets' => $widgets,
        ]);

    $response->assertOk();

    $user->refresh();
    expect($user->dashboard_widgets)->toBe($widgets);
});

it('validates that up to 6 widgets can be saved', function (): void {
    $tenant = Tenant::factory()->create(['slug' => 'widget-tenant']);
    $user   = User::factory()->create(['tenant_id' => $tenant->id]);

    $widgets = ['W1', 'W2', 'W3', 'W4', 'W5', 'W6', 'W7'];

    $response = $this->actingAs($user)
        ->postJson("http://widget-tenant.localhost/settings/dashboard/widgets", [
            'widgets' => $widgets,
        ]);

    $response->assertStatus(422);
});
