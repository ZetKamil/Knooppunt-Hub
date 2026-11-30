<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AdStatDaily;
use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdStatDaily>
 */
class AdStatDailyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'date' => fake()->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            'spend_cents' => fake()->numberBetween(1500, 4500),
            'impressions' => fake()->numberBetween(800, 3500),
            'clicks' => fake()->numberBetween(25, 140),
            'leads' => fake()->numberBetween(0, 3),
        ];
    }
}
