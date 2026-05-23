<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Plan;
use App\Models\SubscriptionStatus;
use App\Models\Tenant;
use App\Models\TenantSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TenantSubscription>
 */
class TenantSubscriptionFactory extends Factory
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
            'plan_id'                => Plan::factory(),
            'subscription_status_id' => SubscriptionStatus::factory(),
            'starts_at'              => now()->toDateString(),
            'ends_at'                => now()->addYear()->toDateString(),
        ];
    }
}
