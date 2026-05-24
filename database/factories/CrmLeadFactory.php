<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Client;
use App\Models\CrmPipelineStage;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CrmLead>
 */
class CrmLeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id'             => Tenant::factory(),
            'client_id'             => Client::factory(),
            'crm_pipeline_stage_id' => CrmPipelineStage::factory(),
            'title'                 => $this->faker->sentence(),
            'description'           => $this->faker->paragraph(),
            'value'                 => $this->faker->numberBetween(100000, 1000000), // R$ 1.000,00 - R$ 10.000,00
        ];
    }
}
