<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\AccountPayable;
use App\Models\PayableStatus;
use App\Models\Supplier;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AccountPayable>
 */
class AccountPayableFactory extends Factory
{
    protected $model = AccountPayable::class;

    public function definition(): array
    {
        return [
            'tenant_id'   => Tenant::factory(),
            'supplier_id' => Supplier::factory(),
            'status_id'   => PayableStatus::factory(),
            'description' => $this->faker->sentence(),
            'amount'      => $this->faker->numberBetween(1000, 100000),
            'due_date'    => $this->faker->date(),
        ];
    }
}
