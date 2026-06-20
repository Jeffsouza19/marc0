<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\Scrap;
use App\Models\ScrapStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Scrap>
 */
class ScrapFactory extends Factory
{
    protected $model = Scrap::class;

    public function definition(): array
    {
        $width = $this->faker->randomFloat(2, 30, 300);
        $height = $this->faker->randomFloat(2, 30, 300);
        $area = round(($width * $height) / 10_000, 4);

        return [
            'tenant_id'              => Tenant::factory(),
            'product_id'             => Product::factory(),
            'scrap_status_id'        => ScrapStatus::factory(),
            'width'                  => $width,
            'height'                 => $height,
            'area'                   => $area,
            'thickness'              => $this->faker->randomFloat(2, 1, 5),
            'quantity'               => 1,
            'unit_cost'              => $this->faker->randomFloat(2, 5, 150),
            'sale_price'            => $this->faker->randomFloat(2, 10, 300),
            'material_description'  => $this->faker->randomElement([
                'Mármore Carrara Branco',
                'Granito Preto São Gabriel',
                '石英石 кварцевый',
                'Mármore Travertino',
                'Granito Vermelho',
            ]),
            'notes'                  => $this->faker->optional()->sentence(),
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes): array => [
            'scrap_status_id' => ScrapStatus::where('name', 'Available')->first()?->id,
        ]);
    }

    public function discarded(): static
    {
        return $this->state(fn (array $attributes): array => [
            'scrap_status_id' => ScrapStatus::where('name', 'Discarded')->first()?->id,
            'discarded_at'    => now(),
        ]);
    }
}