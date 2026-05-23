<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Plan;
use App\Models\PlanStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'           => $this->faker->word(),
            'price'          => $this->faker->randomFloat(2, 10, 500),
            'description'    => $this->faker->sentence(),
            'plan_status_id' => PlanStatus::factory(),
        ];
    }
}
