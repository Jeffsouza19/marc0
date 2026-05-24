<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\CalendarEventType;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CalendarEvent>
 */
class CalendarEventFactory extends Factory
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
            'calendar_event_type_id' => CalendarEventType::factory(),
            'title'                  => $this->faker->sentence(),
            'description'            => $this->faker->paragraph(),
            'starts_at'              => $this->faker->dateTimeBetween('now', '+1 week'),
            'ends_at'                => $this->faker->dateTimeBetween('+1 week', '+2 weeks'),
            'google_event_id'        => null,
        ];
    }
}
