<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Conversation>
 */
class ConversationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id'              => Tenant::factory(),
            'contact_name'           => $this->faker->name(),
            'contact_phone'          => $this->faker->phoneNumber(),
            'last_client_message_at' => now(),
            'last_message_at'        => now(),
            'is_answered'            => true,
        ];
    }
}
