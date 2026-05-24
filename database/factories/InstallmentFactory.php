<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Installment;
use App\Models\InstallmentStatus;
use App\Models\Sale;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Installment>
 */
class InstallmentFactory extends Factory
{
    protected $model = Installment::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'sale_id'   => Sale::factory(),
            'status_id' => InstallmentStatus::factory(),
            'amount'    => $this->faker->numberBetween(1000, 100000),
            'due_date'  => $this->faker->date(),
        ];
    }
}
