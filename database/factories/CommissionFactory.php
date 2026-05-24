<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Commission;
use App\Models\CommissionStatus;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commission>
 */
class CommissionFactory extends Factory
{
    protected $model = Commission::class;

    public function definition(): array
    {
        return [
            'tenant_id'  => Tenant::factory(),
            'user_id'    => User::factory(),
            'sale_id'    => Sale::factory(),
            'status_id'  => CommissionStatus::factory(),
            'amount'     => $this->faker->numberBetween(1000, 10000),
            'percentage' => 500, // 5%
        ];
    }
}
