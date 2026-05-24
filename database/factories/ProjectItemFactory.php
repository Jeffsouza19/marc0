<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProjectVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProjectItem>
 */
class ProjectItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity  = $this->faker->randomFloat(2, 1, 10);
        $unitPrice = $this->faker->randomFloat(2, 10, 500);

        return [
            'project_version_id' => ProjectVersion::factory(),
            'product_id'         => Product::factory(),
            'quantity'           => $quantity,
            'unit_price'         => $unitPrice,
            'subtotal'           => $quantity * $unitPrice,
        ];
    }
}
