<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\KanbanStage;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id'       => Tenant::factory(),
            'name'            => $this->faker->sentence(3),
            'client_name'     => $this->faker->name(),
            'client_email'    => $this->faker->safeEmail(),
            'client_phone'    => $this->faker->phoneNumber(),
            'kanban_stage_id' => KanbanStage::factory(),
        ];
    }
}
