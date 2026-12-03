<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Contracts\AdPlatformServiceInterface;
use App\Contracts\AnalyticsServiceInterface;
use App\Enums\CampaignStatus;
use App\Models\AdStatDaily;
use App\Models\AnalyticsStatDaily;
use App\Models\Campaign;
use App\Models\Tenant;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\Backoff;
use Illuminate\Queue\Attributes\FailOnTimeout;
use Illuminate\Queue\Attributes\Tries;

/**
 * Synchronizes yesterday and today's ad and GA4 analytics stats for a single active tenant.
 */
#[Tries(3)]
#[Backoff([60, 300])]
#[FailOnTimeout]
class SyncTenantStatsJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $tenantId,
    ) {}

    public function uniqueId(): string
    {
        return (string) $this->tenantId;
    }

    public function handle(
        AdPlatformServiceInterface $adPlatform,
        AnalyticsServiceInterface $analytics,
    ): void {
        $tenant = Tenant::query()
            ->select(['id', 'ga4_property_id', 'is_active'])
            ->find($this->tenantId);

        if ($tenant === null || ! $tenant->is_active) {
            return;
        }

        $to = CarbonImmutable::today();
        $from = $to->subDay();

        $campaigns = Campaign::query()
            ->forTenant($tenant)
            ->where('status', CampaignStatus::Active)
            ->get();

        foreach ($campaigns as $campaign) {
            foreach ($adPlatform->fetchDailyStats($campaign, $from, $to) as $stat) {
                $adStat = AdStatDaily::query()
                    ->where('campaign_id', $campaign->id)
                    ->whereDate('date', $stat['date'])
                    ->first() ?? new AdStatDaily;

                $adStat->fill([
                    'campaign_id' => $campaign->id,
                    'date' => $stat['date'],
                    'spend_cents' => $stat['spend_cents'],
                    'impressions' => $stat['impressions'],
                    'clicks' => $stat['clicks'],
                    'leads' => $stat['leads_count'],
                ]);
                $adStat->save();
            }
        }

        foreach ($analytics->fetchDailyTraffic($tenant, $from, $to) as $traffic) {
            $record = AnalyticsStatDaily::query()
                ->forTenant($tenant)
                ->whereDate('date', $traffic['date'])
                ->first() ?? new AnalyticsStatDaily;

            // Assign tenant_id explicitly because it is excluded from #[Fillable].
            $record->tenant_id = $tenant->id;
            $record->fill([
                'date' => $traffic['date'],
                'users' => $traffic['users'],
                'sessions' => $traffic['sessions'],
                'pageviews' => $traffic['pageviews'],
                'conversions' => $traffic['conversions'],
            ]);
            $record->save();
        }
    }
}
