<?php

declare(strict_types=1);

namespace App\Actions\Fulfillment;

use App\Enums\AdPlatform;
use App\Enums\CampaignStatus;
use App\Enums\FulfillmentTaskStatus;
use App\Enums\FulfillmentTaskType;
use App\Models\Campaign;
use App\Models\FulfillmentTask;
use App\Models\NicheBlueprint;
use App\Models\Tenant;
use App\Models\TenantCampaignPack;
use App\Services\BlueprintVariableResolver;
use App\Services\EmploymentComplianceLinter;
use Illuminate\Support\Facades\DB;

/**
 * Clones a NicheBlueprint Snapshot onto a Tenant, creating its funnel config, campaign pack, and 5 tasks.
 */
class ApplyBlueprintToTenantAction
{
    public function __construct(
        private readonly BlueprintVariableResolver $resolver,
        private readonly EmploymentComplianceLinter $linter,
    ) {}

    /**
     * @param  array<string, string>  $customValues
     * @return array{campaign: Campaign, pack: TenantCampaignPack}
     */
    public function execute(
        Tenant $tenant,
        NicheBlueprint $blueprint,
        array $customValues = [],
    ): array {
        $marketCode = $customValues['market_code'] ?? $blueprint->market_code ?? $tenant->market_code ?? 'BE';
        $marketConfig = config("markets.{$marketCode}", config('markets.BE'));
        $minRadius = (int) ($marketConfig['min_radius_km'] ?? 15);
        $defaultRadius = (int) ($marketConfig['default_radius_km'] ?? 20);

        $city = $customValues['city'] ?? 'West-Vlaanderen';
        $radiusKm = max($minRadius, (int) ($customValues['radius_km'] ?? $defaultRadius));
        $jobTitle = $customValues['job_title'] ?? ($blueprint->werkenbij_template['job_title'] ?? 'Vakman');

        $variables = [
            'company_name' => $customValues['company_name'] ?? $tenant->name,
            'city' => $city,
            'radius_km' => (string) $radiusKm,
            'job_title' => $jobTitle,
            'werkenbij_url' => route('werkenbij.show', $tenant->slug),
        ];

        $werkenbij = $this->resolver->resolveArray($blueprint->werkenbij_template, $variables);
        $werkenbij['interim_saving_cents'] = $blueprint->default_interim_saving_cents;

        $adPack = $this->resolver->resolveArray($blueprint->ad_pack_template, $variables);
        $metaCopy = [
            'primary_texts' => $adPack['meta_primary_texts'] ?? [],
            'headlines' => $adPack['meta_headlines'] ?? [],
            'descriptions' => $adPack['meta_descriptions'] ?? [],
            'cta' => 'Meer informatie',
            'targeting_spec' => [
                'special_ad_category' => 'EMPLOYMENT',
                'city' => $city,
                'radius_km' => $radiusKm,
            ],
        ];
        $googleCopy = [
            'headlines' => $adPack['google_headlines'] ?? [],
            'descriptions' => $adPack['google_descriptions'] ?? [],
            'keywords' => ["vacature {$blueprint->slug} {$city}"],
        ];
        $creativeBrief = $adPack['creative_brief'] ?? [];
        $warnings = $this->linter->lint($metaCopy, $googleCopy, $radiusKm, $marketCode);

        return DB::transaction(function () use ($tenant, $blueprint, $marketCode, $marketConfig, $variables, $werkenbij, $city, $radiusKm, $metaCopy, $googleCopy, $creativeBrief, $warnings): array {
            $tenant->market_code = $marketCode;
            $tenant->niche_blueprint_id = $blueprint->id;
            $tenant->custom_values = $variables;
            $tenant->werkenbij_config = $werkenbij;
            $tenant->save();

            $campaign = new Campaign;
            $campaign->tenant_id = $tenant->id;
            $campaign->fill([
                'name' => "{$blueprint->name} — {$city}",
                'platform' => AdPlatform::Meta,
                'type' => $blueprint->campaign_type,
                'status' => CampaignStatus::Draft,
            ]);
            $campaign->target_city = $city;
            $campaign->target_radius_km = $radiusKm;
            $campaign->special_ad_category = (string) ($marketConfig['special_ad_category'] ?? 'EMPLOYMENT');
            $campaign->save();

            $pack = new TenantCampaignPack;
            $pack->tenant_id = $tenant->id;
            $pack->fill([
                'campaign_id' => $campaign->id,
                'niche_blueprint_id' => $blueprint->id,
                'status' => 'ready',
                'meta_ad_copy' => $metaCopy,
                'google_ad_copy' => $googleCopy,
                'creative_brief' => $creativeBrief,
                'compliance_warnings' => $warnings,
                'generated_by' => 'blueprint',
            ]);
            $pack->save();

            $this->seedFulfillmentTasks($tenant, $pack, $variables['werkenbij_url']);

            return [
                'campaign' => $campaign,
                'pack' => $pack,
            ];
        });
    }

    private function seedFulfillmentTasks(Tenant $tenant, TenantCampaignPack $pack, string $werkenbijUrl): void
    {
        $tasks = [
            [
                'type' => FulfillmentTaskType::CollectAssets,
                'title' => 'Foto’s & Meta BM-toegang verzamelen',
                'instructions' => 'Vraag partnertoegang aan in Meta Business Manager en upload 3 echte werffoto’s.',
            ],
            [
                'type' => FulfillmentTaskType::DesignCreatives,
                'title' => 'Advertentiebeelden ontwerpen (1080x1080 & 1080x1920)',
                'instructions' => 'Gebruik de creative brief uit het campagnepakket en voeg de uiteindelijke link toe als deliverable.',
            ],
            [
                'type' => FulfillmentTaskType::SetupAds,
                'title' => 'Meta/Google campagne opzetten (Employment >=15 km)',
                'instructions' => "Kopieer de goedgekeurde teksten uit het pakket en verwijs naar {$werkenbijUrl}.",
            ],
            [
                'type' => FulfillmentTaskType::QaSpeedToLead,
                'title' => '3-seconden Speed-to-Lead test uitvoeren',
                'instructions' => "Dien een testaanvraag in op {$werkenbijUrl} en bevestig dat Telegram/E-mail aankomt.",
            ],
            [
                'type' => FulfillmentTaskType::PublishUpdate,
                'title' => 'Eerste update in klantendagboek publiceren',
                'instructions' => 'Publiceer het eerste bericht in "Wat wij deze week voor jou deden".',
            ],
        ];

        foreach ($tasks as $index => $item) {
            $task = new FulfillmentTask;
            $task->tenant_id = $tenant->id;
            $task->fill([
                'tenant_campaign_pack_id' => $pack->id,
                'task_type' => $item['type'],
                'title' => $item['title'],
                'instructions' => $item['instructions'],
                'status' => FulfillmentTaskStatus::Todo,
                'sort_order' => $index + 1,
            ]);
            $task->save();
        }
    }
}
