<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Check;
use App\Models\CheckHistory;
use App\Models\CheckStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CheckHistory>
 */
class CheckHistoryFactory extends Factory
{
    protected $model = CheckHistory::class;

    public function definition(): array
    {
        return [
            'check_id'      => Check::factory(),
            'new_status_id' => CheckStatus::factory(),
            'user_id'       => User::factory(),
            'description'   => $this->faker->sentence(),
        ];
    }
}
