<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CampaignStatus;
use App\Enums\CampaignType;
use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Enums\ProspectStatus;
use App\Enums\UserRole;
use App\Models\AdStatDaily;
use App\Models\AgencyUpdate;
use App\Models\AnalyticsStatDaily;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Prospect;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Super Admin account
        $admin = User::factory()->make([
            'name' => 'Kamil (Super Admin)',
            'email' => 'admin@knooppunthub.be',
            'password' => Hash::make('password'),
        ]);
        $admin->role = UserRole::SuperAdmin;
        $admin->tenant_id = null;
        $admin->save();

        // 2. Two realistic West-Flanders demo tenants
        $tenants = [
            [
                'name' => 'Bouwbedrijf De Vos Roeselare',
                'slug' => 'bouwbedrijf-de-vos',
                'owner_name' => 'Pieter De Vos',
                'owner_email' => 'pieter@bouwbedrijfdevos.be',
                'campaign_name' => 'Werving Ervaren Metser — Roeselare',
                'job_title' => 'Ervaren Metser / Ruwbouwarbeider',
                'questions' => [
                    'Hoeveel jaar ervaring heb je in de ruwbouw?',
                    'Beschik je over een rijbewijs B of VCA-attest?',
                    'Wanneer kan je opstarten op de werf?',
                ],
            ],
            [
                'name' => 'Transport Peeters Waregem',
                'slug' => 'transport-peeters',
                'owner_name' => 'Marc Peeters',
                'owner_email' => 'marc@transportpeeters.be',
                'campaign_name' => 'Chauffeur CE Nationaal — Waregem',
                'job_title' => 'Vrachtwagenchauffeur CE (Nationaal)',
                'questions' => [
                    'Heb je een geldig rijbewijs CE + code 95?',
                    'Hoeveel jaar rijervaring heb je met trekker-oplegger?',
                    'Woon je binnen 30 km van Waregem?',
                ],
            ],
        ];

        foreach ($tenants as $config) {
            $rawApiKey = 'kh_live_'.Str::random(32);

            $tenant = new Tenant([
                'name' => $config['name'],
                'slug' => $config['slug'],
                'notification_email' => $config['owner_email'],
                'notification_phone' => '+32470123456',
                'werkenbij_config' => [
                    'job_title' => $config['job_title'],
                    'primary_color' => '#1E40AF',
                    'interim_saving_cents' => 150000,
                    'questions' => $config['questions'],
                ],
            ]);
            $tenant->api_key_prefix = substr($rawApiKey, 0, 12);
            $tenant->api_key_hash = hash('sha256', $rawApiKey);
            $tenant->is_active = true;
            $tenant->save();

            $this->command?->info("Demo API Key [{$tenant->slug}]: {$rawApiKey}");

            $clientUser = User::factory()->make([
                'name' => $config['owner_name'],
                'email' => $config['owner_email'],
                'password' => Hash::make('password'),
            ]);
            $clientUser->tenant_id = $tenant->id;
            $clientUser->role = UserRole::Client;
            $clientUser->save();

            $campaign = new Campaign([
                'name' => $config['campaign_name'],
                'type' => CampaignType::Recruitment,
                'status' => CampaignStatus::Active,
            ]);
            $campaign->tenant_id = $tenant->id;
            $campaign->save();

            // 14 days of Meta Ads + GA4 stats (€30/day => €420 / 14 leads = €30 CPL)
            for ($day = 13; $day >= 0; $day--) {
                $date = now()->subDays($day)->toDateString();

                AdStatDaily::create([
                    'campaign_id' => $campaign->id,
                    'date' => $date,
                    'spend_cents' => 3000,
                    'impressions' => fake()->numberBetween(1100, 2400),
                    'clicks' => fake()->numberBetween(35, 95),
                    'leads' => 1,
                ]);

                $analytics = new AnalyticsStatDaily([
                    'date' => $date,
                    'users' => fake()->numberBetween(45, 140),
                    'sessions' => fake()->numberBetween(60, 180),
                    'pageviews' => fake()->numberBetween(120, 420),
                    'conversions' => fake()->numberBetween(0, 2),
                ]);
                $analytics->tenant_id = $tenant->id;
                $analytics->save();
            }

            // 8 realistic leads per tenant
            $statuses = [
                LeadStatus::New,
                LeadStatus::New,
                LeadStatus::Contacted,
                LeadStatus::Contacted,
                LeadStatus::Qualified,
                LeadStatus::Won,
                LeadStatus::Lost,
                LeadStatus::New,
            ];

            foreach ($statuses as $index => $status) {
                $lead = new Lead([
                    'campaign_id' => $campaign->id,
                    'source' => 'werkenbij',
                    'full_name' => fake()->name(),
                    'phone' => '+3247'.fake()->numerify('#######'),
                    'email' => $index % 2 === 0 ? fake()->safeEmail() : null,
                    'estimated_value_cents' => $status === LeadStatus::Won ? 250000 : 150000,
                    'extra_data' => [
                        'experience' => '4 jaar',
                        'license' => 'Rijbewijs B / CE',
                        'availability' => 'Binnen 2 weken',
                    ],
                    'status' => $status,
                    'gdpr_talent_pool_consent' => $index === 6,
                    'whatsapp_opt_in' => $index % 2 === 0,
                ]);
                $lead->tenant_id = $tenant->id;
                $lead->gdpr_consented_at = now()->subDays($index);

                if ($status === LeadStatus::Lost) {
                    $lead->rejected_at = now()->subDays(2);
                    $lead->expires_at = $lead->gdpr_talent_pool_consent
                        ? now()->addMonths(6)
                        : now()->addDays(28);
                }

                $lead->save();

                if ($index === 0) {
                    LeadActivity::create([
                        'lead_id' => $lead->id,
                        'user_id' => $clientUser->id,
                        'type' => LeadActivityType::Note,
                        'content' => 'Eerste telefonische kennismaking gepland voor morgen 17:30.',
                    ]);
                }
            }

            // 3 Agency updates in Dutch
            for ($u = 1; $u <= 3; $u++) {
                $update = new AgencyUpdate([
                    'user_id' => $admin->id,
                    'title' => "Optimalisatie week {$u}: nieuwe wervingsadvertenties actief",
                    'description' => 'Advertentieteksten en doelgroep in West-Vlaanderen aangescherpt voor lagere kost per kandidaat.',
                    'published_at' => now()->subDays($u * 3),
                ]);
                $update->tenant_id = $tenant->id;
                $update->save();
            }
        }

        // 5 West-Flanders prospects (VDAB / KBO)
        $prospects = [
            ['company_name' => 'Dakwerken Vermeulen BV', 'industry' => 'Dakwerken', 'city' => 'Kortrijk', 'status' => ProspectStatus::ToCall],
            ['company_name' => 'Grondwerken Vandenberghe', 'industry' => 'Grondwerken', 'city' => 'Roeselare', 'status' => ProspectStatus::New],
            ['company_name' => 'Metaalconstructie Janssens', 'industry' => 'Metaal', 'city' => 'Waregem', 'status' => ProspectStatus::Interested],
            ['company_name' => 'Algemene Bouw Maes', 'industry' => 'Bouw', 'city' => 'Ieper', 'status' => ProspectStatus::Meeting],
            ['company_name' => 'Logistiek Van Acker', 'industry' => 'Transport', 'city' => 'Tielt', 'status' => ProspectStatus::NoAnswer],
        ];

        foreach ($prospects as $prospectData) {
            Prospect::create(array_merge([
                'source' => 'vdab_kbo',
                'owner_name' => fake()->name(),
                'phone' => '+3251'.fake()->numerify('######'),
            ], $prospectData));
        }
    }
}
