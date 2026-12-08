<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AdPlatform;
use App\Enums\CampaignStatus;
use App\Enums\CampaignType;
use App\Models\Concerns\BelongsToTenant;
use App\Policies\CampaignPolicy;
use Database\Factories\CampaignFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['meta_campaign_id', 'name', 'platform', 'type', 'status'])]

#[UsePolicy(CampaignPolicy::class)]

class Campaign extends Model
{
    /** @use HasFactory<CampaignFactory> */
    use BelongsToTenant, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'platform' => AdPlatform::class,
            'type' => CampaignType::class,
            'status' => CampaignStatus::class,
        ];
    }

    public function adStatsDaily(): HasMany
    {
        return $this->hasMany(AdStatDaily::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
