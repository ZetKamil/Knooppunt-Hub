<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AdPlatform;
use App\Enums\CampaignStatus;
use App\Enums\CampaignType;
use App\Models\Campaign;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'platform' => AdPlatform::Meta,
            'tenant_id' => Tenant::factory(),
            'name' => fake()->randomElement(['Werving Metser Roeselare', 'Chauffeur CE Waregem', 'Klantenwerving Renovatie']),
            'type' => CampaignType::Recruitment,
            'status' => CampaignStatus::Active,
        ];
    }
}
