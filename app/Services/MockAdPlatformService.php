<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\AdPlatformServiceInterface;
use App\Models\Campaign;
use Carbon\CarbonImmutable;

/**
 * Deterministic mock implementation of AdPlatformServiceInterface for sales demos and local testing.
 */
final readonly class MockAdPlatformService implements AdPlatformServiceInterface
{
    /**
     * Generate realistic, deterministic daily ad metrics for a campaign within an inclusive date range.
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
        $current = $from->startOfDay();
        $end = $to->startOfDay();

        if ($current->greaterThan($end)) {
            return [];
        }

        $stats = [];

        while ($current->lessThanOrEqualTo($end)) {
            $dateString = $current->toDateString();

            // Use a pure hash seed so demo charts stay stable across page reloads without mutating global RNG state.
            $seed = (int) sprintf('%u', crc32($campaign->id.'|'.$dateString));

            // Recruitment ads in Belgium typically see lower spend and volume on weekends.
            $weekendFactor = $current->isWeekend() ? 0.7 : 1.0;

            $baseSpendCents = 2200 + ($seed % 2400); // €22.00 – €45.99/day
            $spendCents = (int) round($baseSpendCents * $weekendFactor);

            // Simulate ~€10 CPM and ~1.8%–2.8% CTR typical for Meta Employment campaigns.
            $impressions = max(100, (int) round(($spendCents / 100) * (90 + ($seed % 45))));
            $ctrPermille = 18 + ($seed % 11);
            $clicks = max(1, (int) round($impressions * ($ctrPermille / 1000)));
            $leadsCount = (int) floor($clicks * (0.08 + (($seed % 9) / 100)));

            $stats[] = [
                'date' => $dateString,
                'spend_cents' => $spendCents,
                'impressions' => $impressions,
                'clicks' => $clicks,
                'leads_count' => $leadsCount,
            ];

            $current = $current->addDay();
        }

        return $stats;
    }
}
