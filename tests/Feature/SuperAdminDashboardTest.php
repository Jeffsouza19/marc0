<?php

declare(strict_types = 1);

use App\Models\Plan;
use App\Models\SubscriptionStatus;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\TenantSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns accurate SaaS metrics on the super admin dashboard', function (): void {
    $activeTenantStatus = TenantStatus::factory()->create(['name' => 'Active']);
    $activeSubStatus    = SubscriptionStatus::factory()->create(['name' => 'Active']);

    $plan = Plan::factory()->create(['price' => 100]);

    // Create 3 active tenants with subscriptions
    Tenant::factory()->count(3)->create(['status_id' => $activeTenantStatus->id])->each(function ($tenant) use ($plan, $activeSubStatus): void {
        TenantSubscription::factory()->create([
            'tenant_id'              => $tenant->id,
            'plan_id'                => $plan->id,
            'subscription_status_id' => $activeSubStatus->id,
        ]);
    });

    // Create a Super Admin user (no tenant_id)
    $admin = User::factory()->create(['tenant_id' => null]);

    $response = $this->actingAs($admin)
        ->get(route('central.admin.dashboard'));

    $response->assertOk();
    $response->assertViewHas('totalActiveTenants', 3);
    $response->assertViewHas('mrr', 300.00);
});

it('manually suspending a tenant immediately blocks user access', function (): void {
    $activeStatus    = TenantStatus::factory()->create(['name' => 'Active']);
    $suspendedStatus = TenantStatus::factory()->create(['name' => 'Suspended']);

    $tenant = Tenant::factory()->create(['status_id' => $activeStatus->id, 'slug' => 'to-be-suspended']);
    $user   = User::factory()->create(['tenant_id' => $tenant->id]);
    $admin  = User::factory()->create(['tenant_id' => null]);

    // Suspend via admin dashboard
    $response = $this->actingAs($admin)
        ->post(route('central.admin.tenants.suspend', $tenant));

    $response->assertRedirect();

    $tenant->refresh();
    expect($tenant->status->name)->toBe('Suspended');

    // Assert user is blocked
    $this->actingAs($user)
        ->get("http://to-be-suspended.localhost/dashboard")
        ->assertForbidden();
});
