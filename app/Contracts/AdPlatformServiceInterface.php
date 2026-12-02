<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Campaign;
use Carbon\CarbonImmutable;

/**
 * Contract for fetching daily advertising performance metrics from an external ad platform.
 */
interface AdPlatformServiceInterface
{
    /**
     * Fetch daily ad statistics for a given campaign within an inclusive date range.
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
    ): array;
}
