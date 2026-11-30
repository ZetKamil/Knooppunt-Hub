<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AgencyUpdate;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AgencyUpdate>
 */
class AgencyUpdateFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'title' => 'Nieuwe advertentiecampagne gelanceerd in West-Vlaanderen',
            'description' => fake()->paragraph(),
            'published_at' => now(),
        ];
    }
}
