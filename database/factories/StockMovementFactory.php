<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockMovementType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    protected $model = StockMovement::class;

    public function definition(): array
    {
        $type          = $this->faker->randomElement(['IN', 'OUT']);
        $quantity      = $this->faker->numberBetween(1, 50);
        $balanceBefore = $type === 'OUT' ? $quantity : 0;
        $balanceAfter  = $type === 'OUT' ? 0 : $quantity;

        return [
            'tenant_id'              => Product::factory()->create()->tenant_id,
            'product_id'             => Product::factory(),
            'stock_movement_type_id' => StockMovementType::factory(),
            'quantity'               => $quantity,
            'balance_before'         => $balanceBefore,
            'balance_after'          => $balanceAfter,
            'notes'                  => $this->faker->sentence(),
        ];
    }
}
