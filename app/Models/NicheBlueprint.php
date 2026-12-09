<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CampaignType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Reusable industry Snapshot holding Flemish funnel, ad pack, follow-up, and checklist templates.
 */
#[Fillable([
    'slug',
    'market_code',
    'name',
    'industry_keywords',
    'campaign_type',
    'default_hourly_wage_cents',
    'default_interim_coeff_bps',
    'default_interim_saving_cents',
    'werkenbij_template',
    'ad_pack_template',
    'followup_template',
    'checklist_template',
    'is_active',
])]
class NicheBlueprint extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'industry_keywords' => 'array',
            'campaign_type' => CampaignType::class,
            'default_hourly_wage_cents' => 'integer',
            'default_interim_coeff_bps' => 'integer',
            'default_interim_saving_cents' => 'integer',
            'werkenbij_template' => 'array',
            'ad_pack_template' => 'array',
            'followup_template' => 'array',
            'checklist_template' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
