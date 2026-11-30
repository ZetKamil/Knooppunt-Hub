<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProspectStatus;
use App\Models\Prospect;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prospect>
 */
class ProspectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'source' => 'vdab_kbo',
            'company_name' => fake()->company(),
            'industry' => fake()->randomElement(['Bouw', 'Transport', 'Dakwerken']),
            'city' => fake()->randomElement(['Roeselare', 'Kortrijk', 'Waregem', 'Ieper']),
            'owner_name' => fake()->name(),
            'phone' => '+3251'.fake()->numerify('######'),
            'status' => ProspectStatus::New,
        ];
    }
}
