<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\InstallmentStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InstallmentStatus>
 */
class InstallmentStatusFactory extends Factory
{
    protected $model = InstallmentStatus::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name'      => $this->faker->word(),
            'color'     => $this->faker->hexColor(),
        ];
    }
}
