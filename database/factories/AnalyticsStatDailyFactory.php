<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AnalyticsStatDaily;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnalyticsStatDaily>
 */
class AnalyticsStatDailyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'date' => fake()->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            'users' => fake()->numberBetween(30, 200),
            'sessions' => fake()->numberBetween(40, 260),
            'pageviews' => fake()->numberBetween(80, 600),
            'conversions' => fake()->numberBetween(0, 5),
        ];
    }
}
