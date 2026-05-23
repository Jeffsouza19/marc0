<?php

declare(strict_types = 1);

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\PlanStatus;
use App\Models\SubscriptionStatus;
use App\Models\TenantInvoiceStatus;
use App\Models\TenantStatus;
use Illuminate\Database\Seeder;

class TenancyLookupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // 1. Tenant Statuses
        $tenantStatuses = ['Active', 'Suspended', 'Trial', 'Pending'];

        foreach ($tenantStatuses as $status) {
            TenantStatus::updateOrCreate(['name' => $status]);
        }

        // 2. Plan Statuses
        $planStatuses = ['Active', 'Inactive'];

        foreach ($planStatuses as $status) {
            PlanStatus::updateOrCreate(['name' => $status]);
        }

        // 3. Subscription Statuses
        $subscriptionStatuses = ['Active', 'Past Due', 'Suspended', 'Trial', 'Cancelled'];

        foreach ($subscriptionStatuses as $status) {
            SubscriptionStatus::updateOrCreate(['name' => $status]);
        }

        // 4. Tenant Invoice Statuses
        $invoiceStatuses = ['Pending', 'Paid', 'Overdue', 'Cancelled'];

        foreach ($invoiceStatuses as $status) {
            TenantInvoiceStatus::updateOrCreate(['name' => $status]);
        }

        // 5. Default Plan
        $activePlanStatus = PlanStatus::where('name', 'Active')->first();

        if ($activePlanStatus) {
            Plan::updateOrCreate(
                ['name' => 'Standard'],
                [
                    'price'          => 99.90,
                    'description'    => 'Standard monthly plan for wood/stonework operations.',
                    'plan_status_id' => $activePlanStatus->id,
                ]
            );
        }
    }
}
