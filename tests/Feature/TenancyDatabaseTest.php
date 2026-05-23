<?php

declare(strict_types = 1);

use App\Models\PlanStatus;
use App\Models\SubscriptionStatus;
use App\Models\Tenant;
use App\Models\TenantInvoiceStatus;
use App\Models\TenantStatus;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('database lookup tables are populated correctly with standard statuses after running seeders', function (): void {
    $this->seed(TenancyLookupSeeder::class);

    expect(TenantStatus::where('name', 'Active')->exists())->toBeTrue();
    expect(TenantStatus::where('name', 'Suspended')->exists())->toBeTrue();
    expect(TenantStatus::where('name', 'Trial')->exists())->toBeTrue();
    expect(TenantStatus::where('name', 'Pending')->exists())->toBeTrue();

    expect(PlanStatus::where('name', 'Active')->exists())->toBeTrue();
    expect(PlanStatus::where('name', 'Inactive')->exists())->toBeTrue();

    expect(SubscriptionStatus::where('name', 'Active')->exists())->toBeTrue();
    expect(SubscriptionStatus::where('name', 'Past Due')->exists())->toBeTrue();
    expect(SubscriptionStatus::where('name', 'Suspended')->exists())->toBeTrue();
    expect(SubscriptionStatus::where('name', 'Trial')->exists())->toBeTrue();
    expect(SubscriptionStatus::where('name', 'Cancelled')->exists())->toBeTrue();

    expect(TenantInvoiceStatus::where('name', 'Pending')->exists())->toBeTrue();
    expect(TenantInvoiceStatus::where('name', 'Paid')->exists())->toBeTrue();
    expect(TenantInvoiceStatus::where('name', 'Overdue')->exists())->toBeTrue();
    expect(TenantInvoiceStatus::where('name', 'Cancelled')->exists())->toBeTrue();
});

test('a Tenant model can be created and links to a status', function (): void {
    $this->seed(TenancyLookupSeeder::class);

    $activeStatus = TenantStatus::where('name', 'Active')->first();

    $tenant = Tenant::create([
        'name'      => 'Acme Corp',
        'slug'      => 'acme',
        'cnpj'      => '00.000.000/0001-00',
        'email'     => 'acme@test.com',
        'phone'     => '123456789',
        'status_id' => $activeStatus->id,
    ]);

    expect($tenant->status->name)->toBe('Active');
});
