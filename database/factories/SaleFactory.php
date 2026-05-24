<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectVersion;
use App\Models\Sale;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sale>
 */
class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        return [
            'tenant_id'          => Tenant::factory(),
            'project_id'         => Project::factory(),
            'project_version_id' => ProjectVersion::factory(),
            'total_amount'       => $this->faker->randomFloat(2, 100, 10000),
        ];
    }
}
