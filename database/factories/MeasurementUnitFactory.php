<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\MeasurementUnit;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MeasurementUnit>
 */
class MeasurementUnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $units = [
            ['name' => 'Chapa', 'abbreviation' => 'chp'],
            ['name' => 'Metro Quadrado', 'abbreviation' => 'm²'],
            ['name' => 'Quilo', 'abbreviation' => 'kg'],
            ['name' => 'Caixa', 'abbreviation' => 'cx'],
            ['name' => 'Peça', 'abbreviation' => 'pç'],
            ['name' => 'Metro Linear', 'abbreviation' => 'm'],
        ];

        /** @var array{name: string, abbreviation: string} $unit */
        $unit = fake()->randomElement($units);

        return [
            'tenant_id'    => Tenant::factory(),
            'name'         => $unit['name'] . ' ' . fake()->randomNumber(2),
            'abbreviation' => $unit['abbreviation'],
        ];
    }
}
