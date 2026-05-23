<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\TenantInvoice;
use App\Models\TenantInvoiceStatus;
use App\Models\TenantSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TenantInvoice>
 */
class TenantInvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id'              => Tenant::factory(),
            'tenant_subscription_id' => TenantSubscription::factory(),
            'amount'                 => $this->faker->randomFloat(2, 10, 500),
            'due_date'               => now()->addDays(5)->toDateString(),
            'invoice_status_id'      => TenantInvoiceStatus::factory(),
        ];
    }
}
