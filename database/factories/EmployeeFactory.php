<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id'      => Tenant::factory(),
            'name'           => $this->faker->name(),
            'phone'          => $this->faker->phoneNumber(),
            'email'          => $this->faker->safeEmail(),
            'cpf_cnpj'       => $this->faker->numerify('###########'),
            'job_title'      => $this->faker->jobTitle(),
            'salary'         => $this->faker->numberBetween(150000, 500000), // R$ 1.500,00 - R$ 5.000,00
            'admission_date' => $this->faker->date(),
        ];
    }
}
