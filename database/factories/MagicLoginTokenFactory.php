<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\MagicLoginToken;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MagicLoginToken>
 */
class MagicLoginTokenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'    => \App\Models\User::factory(),
            'token'      => hash('sha256', \Illuminate\Support\Str::random(64)),
            'expires_at' => now()->addMinutes(15),
            'used_at'    => null,
        ];
    }
}
