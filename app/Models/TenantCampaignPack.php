<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stores generated Meta/Google ad copy, creative brief, and compliance warnings for a tenant campaign.
 */
#[Fillable([
    'campaign_id',
    'niche_blueprint_id',
    'status',
    'meta_ad_copy',
    'google_ad_copy',
    'creative_brief',
    'compliance_warnings',
    'generated_by',
])]
class TenantCampaignPack extends Model
{
    use BelongsToTenant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'meta_ad_copy' => 'array',
            'google_ad_copy' => 'array',
            'creative_brief' => 'array',
            'compliance_warnings' => 'array',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function nicheBlueprint(): BelongsTo
    {
        return $this->belongsTo(NicheBlueprint::class);
    }
}
