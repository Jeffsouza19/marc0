<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Environment;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Environment>
 */
class EnvironmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /** @var string $description */
        $description = fake()->randomElement(['Cozinha', 'Banheiro', 'Quarto', 'Sala', 'Escritório', 'Área de Serviço']);

        return [
            'tenant_id'   => Tenant::factory(),
            'slug'        => Str::slug($description) . '-' . fake()->randomNumber(3),
            'description' => $description,
        ];
    }
}
