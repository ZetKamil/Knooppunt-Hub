<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\AnalyticsServiceInterface;
use App\Models\Tenant;
use Carbon\CarbonImmutable;
use RuntimeException;

/**
 * Google Analytics 4 Data API adapter authenticated via Google Cloud Service Account.
 */
final readonly class Ga4AnalyticsService implements AnalyticsServiceInterface
{
    /**
     * @return list<array{date: string, users: int, sessions: int, pageviews: int, conversions: int}>
     */
    public function fetchDailyTraffic(
        Tenant $tenant,
        CarbonImmutable $from,
        CarbonImmutable $to,
    ): array {
        if (! $tenant->ga4_property_id) {
            return [];
        }

        $credentialsPath = config('services.analytics.ga4_credentials_path');
        if (! is_string($credentialsPath) || $credentialsPath === '' || ! is_file($credentialsPath)) {
            throw new RuntimeException('GA4 Service Account credentials file is not configured.');
        }

        // Production integration point for google/analytics-data BetaAnalyticsDataClient::runReport().
        return [];
    }
}
