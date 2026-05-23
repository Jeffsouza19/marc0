<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\PlanStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlanStatus>
 */
class PlanStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
        ];
    }
}
