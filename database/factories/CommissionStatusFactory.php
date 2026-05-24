<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\CommissionStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CommissionStatus>
 */
class CommissionStatusFactory extends Factory
{
    protected $model = CommissionStatus::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name'      => $this->faker->word(),
            'color'     => $this->faker->hexColor(),
        ];
    }
}
