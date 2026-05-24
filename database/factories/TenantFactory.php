<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\TenantStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->company();

        return [
            'name'      => $name,
            'slug'      => Str::slug($name) . '-' . Str::random(4),
            'cnpj'      => $this->faker->unique()->numerify('##.###.###/####-##'),
            'email'     => $this->faker->safeEmail(),
            'phone'     => $this->faker->phoneNumber(),
            'status_id' => TenantStatus::factory(),
        ];
    }
}
