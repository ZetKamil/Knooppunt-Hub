<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Tenant;
use Carbon\CarbonImmutable;

/**
 * Contract for fetching daily website traffic and conversion metrics (e.g., from GA4).
 */
interface AnalyticsServiceInterface
{
    /**
     * Fetch daily analytics metrics for a given tenant within an inclusive date range.
     *
     * @return list<array{
     *     date: string,
     *     users: int,
     *     sessions: int,
     *     pageviews: int,
     *     conversions: int,
     * }>
     */
    public function fetchDailyTraffic(
        Tenant $tenant,
        CarbonImmutable $from,
        CarbonImmutable $to,
    ): array;
}
