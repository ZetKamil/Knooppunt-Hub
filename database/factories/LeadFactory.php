<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\LeadStatus;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'campaign_id' => Campaign::factory(),
            'source' => 'werkenbij',
            'full_name' => fake()->name(),
            'phone' => '+3247'.fake()->numerify('#######'),
            'email' => fake()->safeEmail(),
            'estimated_value_cents' => fake()->randomElement([0, 150000, 250000]),
            'extra_data' => [
                'experience' => '5+ jaar',
                'license' => 'Rijbewijs C+E',
                'availability' => 'Onmiddellijk beschikbaar',
            ],
            'status' => LeadStatus::New,
            'gdpr_consented_at' => now(),
            'gdpr_talent_pool_consent' => false,
            'whatsapp_opt_in' => false,
        ];
    }
}
