<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id'       => Tenant::factory(),
            'conversation_id' => Conversation::factory(),
            'body'            => $this->faker->sentence(),
            'is_from_client'  => true,
        ];
    }
}
