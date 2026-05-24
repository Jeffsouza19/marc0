<?php

declare(strict_types = 1);

use App\Models\SubscriptionStatus;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\TenantSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('suspends a tenant when a subscription overdue webhook is received', function (): void {
    $activeStatus = TenantStatus::factory()->create(['name' => 'Active']);
    $tenant       = Tenant::factory()->create(['status_id' => $activeStatus->id, 'slug' => 'billing-tenant-1']);

    $activeSubStatus = SubscriptionStatus::factory()->create(['name' => 'Active']);
    $subscription    = TenantSubscription::factory()->create([
        'tenant_id'              => $tenant->id,
        'asaas_subscription_id'  => 'sub_12345',
        'subscription_status_id' => $activeSubStatus->id,
    ]);

    $response = $this->postJson("http://billing-tenant-1.localhost/webhooks/asaas", [
        'event'   => 'PAYMENT_OVERDUE',
        'payment' => [
            'subscription' => 'sub_12345',
        ],
    ]);

    $response->assertOk();

    $tenant->refresh();
    $subscription->refresh();

    expect($tenant->status->name)->toBe('Suspended')
        ->and($subscription->status->name)->toBe('Overdue');

    // Assert user cannot access dashboard
    $user = User::factory()->create(['tenant_id' => $tenant->id]);
    $this->actingAs($user)
        ->get("http://billing-tenant-1.localhost/dashboard")
        ->assertForbidden();
});

it('reactivates a suspended tenant when a payment webhook is received', function (): void {
    $activeStatus    = TenantStatus::factory()->create(['name' => 'Active']);
    $suspendedStatus = TenantStatus::factory()->create(['name' => 'Suspended']);
    $tenant          = Tenant::factory()->create(['status_id' => $suspendedStatus->id, 'slug' => 'billing-tenant-2']);

    $overdueSubStatus = SubscriptionStatus::factory()->create(['name' => 'Overdue']);
    $subscription     = TenantSubscription::factory()->create([
        'tenant_id'              => $tenant->id,
        'asaas_subscription_id'  => 'sub_12345',
        'subscription_status_id' => $overdueSubStatus->id,
    ]);

    $response = $this->postJson("http://billing-tenant-2.localhost/webhooks/asaas", [
        'event'   => 'PAYMENT_RECEIVED',
        'payment' => [
            'subscription' => 'sub_12345',
        ],
    ]);

    $response->assertOk();

    $tenant->refresh();
    $subscription->refresh();

    expect($tenant->status->name)->toBe('Active')
        ->and($subscription->status->name)->toBe('Active');

    // Assert user can access dashboard
    $user = User::factory()->create(['tenant_id' => $tenant->id]);
    $this->actingAs($user)
        ->get("http://billing-tenant-2.localhost/dashboard")
        ->assertOk();
});
