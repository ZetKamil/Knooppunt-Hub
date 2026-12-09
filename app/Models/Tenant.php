<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'name',
    'slug',
    'market_code',
    'logo_path',
    'meta_ad_account_id',
    'fb_page_id',
    'ga4_property_id',
    'notification_email',
    'notification_phone',
    'telegram_chat_id',
    'werkenbij_config',
])]
#[Hidden(['api_key_hash'])]
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'werkenbij_config' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function agencyUpdates(): HasMany
    {
        return $this->hasMany(AgencyUpdate::class);
    }

    public function analyticsStatsDaily(): HasMany
    {
        return $this->hasMany(AnalyticsStatDaily::class);
    }

    public function reportSchedule(): HasOne
    {
        return $this->hasOne(ReportSchedule::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(TenantAsset::class);
    }

    public function campaignPacks(): HasMany
    {
        return $this->hasMany(TenantCampaignPack::class);
    }

    public function fulfillmentTasks(): HasMany
    {
        return $this->hasMany(FulfillmentTask::class);
    }
}
