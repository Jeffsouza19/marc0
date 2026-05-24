<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\MeasurementUnit;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tenant = Tenant::factory()->create();
        /** @var string $name */
        $name = fake()->words(2, true);

        return [
            'tenant_id'            => $tenant->id,
            'slug'                 => Str::slug($name) . '-' . fake()->randomNumber(4),
            'brand'                => fake()->company(),
            'purchase_price'       => fake()->randomFloat(2, 10, 500),
            'suggested_sale_price' => fake()->randomFloat(2, 50, 1000),
            'measurement_unit_id'  => MeasurementUnit::factory()->create(['tenant_id' => $tenant->id])->getKey(),
            'supplier_id'          => Supplier::factory()->create(['tenant_id' => $tenant->id])->getKey(),
            'min_stock'            => fake()->randomFloat(3, 0, 10),
            'current_stock'        => 0,
            'total_value'          => 0,
        ];
    }
}
