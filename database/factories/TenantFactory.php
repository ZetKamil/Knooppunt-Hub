<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->company();
        $rawKey = 'kh_live_'.Str::random(32);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'api_key_prefix' => substr($rawKey, 0, 12),
            'api_key_hash' => hash('sha256', $rawKey),
            'notification_email' => fake()->companyEmail(),
            'notification_phone' => '+3247'.fake()->numerify('#######'),
            'werkenbij_config' => [
                'job_title' => 'Bouwvakker / Metser',
                'primary_color' => '#1E40AF',
                'interim_saving_cents' => 150000,
                'questions' => [
                    'Hoeveel jaar ervaring heb je?',
                    'Heb je een rijbewijs B of C?',
                    'Wanneer kan je opstarten?',
                ],
            ],
            'is_active' => true,
        ];
    }
}
