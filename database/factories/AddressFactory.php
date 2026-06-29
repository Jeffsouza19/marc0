<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id'    => Tenant::factory(),
            'street'       => $this->faker->streetName(),
            'neighborhood' => $this->faker->word(),
            'city'         => $this->faker->city(),
            'state'        => $this->faker->randomElement(['SP', 'RJ', 'MG', 'RS', 'SC', 'PR', 'BA', 'PE', 'CE', 'AM']),
            'zip_code'     => $this->faker->postcode(),
        ];
    }
}
