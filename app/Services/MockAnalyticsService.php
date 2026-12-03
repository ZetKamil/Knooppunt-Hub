<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\AnalyticsServiceInterface;
use App\Models\Tenant;
use Carbon\CarbonImmutable;

/**
 * Deterministic mock implementation of AnalyticsServiceInterface for demos and local testing.
 */
final readonly class MockAnalyticsService implements AnalyticsServiceInterface
{
    /**
     * @return list<array{date: string, users: int, sessions: int, pageviews: int, conversions: int}>
     */
    public function fetchDailyTraffic(
        Tenant $tenant,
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
            $seed = (int) sprintf('%u', crc32('ga4|'.$tenant->id.'|'.$dateString));
            $weekendFactor = $current->isWeekend() ? 0.65 : 1.0;

            $users = max(10, (int) round((35 + ($seed % 65)) * $weekendFactor));
            $sessions = (int) round($users * 1.25);
            $pageviews = (int) round($sessions * 2.4);
            $conversions = (int) floor($sessions * (0.04 + (($seed % 4) / 100)));

            $stats[] = [
                'date' => $dateString,
                'users' => $users,
                'sessions' => $sessions,
                'pageviews' => $pageviews,
                'conversions' => $conversions,
            ];

            $current = $current->addDay();
        }

        return $stats;
    }
}
