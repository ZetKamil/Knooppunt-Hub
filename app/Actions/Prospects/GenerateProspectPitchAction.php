<?php

declare(strict_types=1);

namespace App\Actions\Prospects;

use App\Models\NicheBlueprint;
use App\Models\Prospect;
use App\Services\BlueprintVariableResolver;
use Illuminate\Support\Str;

/**
 * Generates an instant, 14-day personalized /demo/{pitch_token} preview and ROI calculator config for a Prospect.
 */
class GenerateProspectPitchAction
{
    public function __construct(
        private readonly BlueprintVariableResolver $resolver,
    ) {}

    public function execute(Prospect $prospect, ?NicheBlueprint $blueprint = null): Prospect
    {
        $resolvedBlueprint = $blueprint ?? $this->matchBlueprintForProspect($prospect);

        $city = $prospect->city ?: 'West-Vlaanderen';
        $variables = [
            'company_name' => $prospect->company_name,
            'city' => $city,
            'radius_km' => '20',
            'job_title' => $resolvedBlueprint->werkenbij_template['job_title'] ?? 'Vakman',
        ];

        $werkenbij = $this->resolver->resolveArray($resolvedBlueprint->werkenbij_template, $variables);

        $prospect->niche_blueprint_id = $resolvedBlueprint->id;
        $prospect->pitch_token = $prospect->pitch_token ?: Str::random(32);
        $prospect->pitch_expires_at = now()->addDays(14);
        $prospect->pitch_config = [
            'company_name' => $prospect->company_name,
            'city' => $city,
            'blueprint_name' => $resolvedBlueprint->name,
            'hourly_wage_cents' => $resolvedBlueprint->default_hourly_wage_cents,
            'interim_coeff_bps' => $resolvedBlueprint->default_interim_coeff_bps,
            'interim_saving_cents' => $resolvedBlueprint->default_interim_saving_cents,
            'werkenbij' => $werkenbij,
        ];
        $prospect->save();

        return $prospect;
    }

    /**
     * Auto-match a NicheBlueprint from the prospect's industry string, falling back to the first active blueprint.
     */
    private function matchBlueprintForProspect(Prospect $prospect): NicheBlueprint
    {
        if ($prospect->nicheBlueprint !== null) {
            return $prospect->nicheBlueprint;
        }

        $industry = strtolower((string) $prospect->industry);
        $blueprints = NicheBlueprint::query()->where('is_active', true)->get();

        if ($industry !== '') {
            foreach ($blueprints as $candidate) {
                foreach ($candidate->industry_keywords ?? [] as $keyword) {
                    if (str_contains($industry, strtolower((string) $keyword))) {
                        return $candidate;
                    }
                }
            }
        }

        return $blueprints->firstOrFail();
    }
}
