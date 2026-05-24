<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\PayableStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PayableStatus>
 */
class PayableStatusFactory extends Factory
{
    protected $model = PayableStatus::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name'      => $this->faker->word(),
            'color'     => $this->faker->hexColor(),
        ];
    }
}
