<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\AdPlatformServiceInterface;
use App\Models\Campaign;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Meta Marketing Graph API adapter for fetching daily campaign insights.
 */
final readonly class MetaMarketingApiService implements AdPlatformServiceInterface
{
    /**
     * Fetch daily ad insights from Meta Graph API for a campaign within an inclusive date range.
     *
     * @return list<array{
     *     date: string,
     *     spend_cents: int,
     *     impressions: int,
     *     clicks: int,
     *     leads_count: int,
     * }>
     */
    public function fetchDailyStats(
        Campaign $campaign,
        CarbonImmutable $from,
        CarbonImmutable $to,
    ): array {
        if (! $campaign->meta_campaign_id || $from->greaterThan($to)) {
            return [];
        }

        $accessToken = config('services.meta.access_token');
        if (! is_string($accessToken) || $accessToken === '') {
            throw new RuntimeException('META_SYSTEM_USER_TOKEN is not configured.');
        }

        $version = config('services.meta.graph_version', 'v21.0');

        $response = Http::withToken($accessToken)
            ->timeout(15)
            ->get("https://graph.facebook.com/{$version}/{$campaign->meta_campaign_id}/insights", [
                'fields' => 'date_start,spend,impressions,clicks,actions',
                'time_increment' => 1,
                'limit' => 100,
                'time_range' => json_encode([
                    'since' => $from->toDateString(),
                    'until' => $to->toDateString(),
                ], JSON_THROW_ON_ERROR),
            ]);

        if ($response->failed()) {
            $response->throw();
        }

        $rows = $response->json('data', []);
        if (! is_array($rows)) {
            return [];
        }

        $stats = [];

        foreach ($rows as $row) {
            if (! is_array($row) || ! isset($row['date_start'])) {
                continue;
            }

            $stats[] = [
                'date' => (string) $row['date_start'],
                'spend_cents' => (int) round(((float) ($row['spend'] ?? 0)) * 100),
                'impressions' => (int) ($row['impressions'] ?? 0),
                'clicks' => (int) ($row['clicks'] ?? 0),
                'leads_count' => $this->extractLeadsCount($row['actions'] ?? []),
            ];
        }

        return $stats;
    }

    /**
     * Sum lead conversion actions from Meta's insights actions array.
     *
     * @param  array<int, array{action_type?: string, value?: string|int}>  $actions
     */
    private function extractLeadsCount(array $actions): int
    {
        if (! is_array($actions)) {
            return 0;
        }

        $total = 0;

        foreach ($actions as $action) {
            $type = $action['action_type'] ?? null;

            if ($type === 'lead' || $type === 'onsite_conversion.lead_grouped') {
                $total += (int) ($action['value'] ?? 0);
            }
        }

        return $total;
    }
}
