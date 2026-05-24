<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Check;
use App\Models\CheckStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Check>
 */
class CheckFactory extends Factory
{
    protected $model = Check::class;

    public function definition(): array
    {
        return [
            'tenant_id'     => Tenant::factory(),
            'status_id'     => CheckStatus::factory(),
            'check_number'  => $this->faker->numerify('######'),
            'bank_name'     => $this->faker->company(),
            'origin_client' => $this->faker->name(),
            'amount'        => $this->faker->numberBetween(1000, 100000),
            'maturity_date' => $this->faker->date(),
        ];
    }
}
