<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\AdPlatformServiceInterface;
use App\Contracts\AnalyticsServiceInterface;
use App\Enums\CampaignStatus;
use App\Jobs\SyncTenantStatsJob;
use App\Models\AnalyticsStatDaily;
use App\Models\Campaign;
use App\Models\Tenant;
use App\Services\Ga4AnalyticsService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

/**
 * Verifies AnalyticsServiceInterface bindings, GA4 guardrails, and SyncTenantStatsJob idempotency.
 */
class AnalyticsAndStatsSyncTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure MockAnalyticsService is bound by default and returns deterministic traffic metrics.
     */
    public function test_mock_analytics_service_is_deterministic(): void
    {
        $tenant = Tenant::factory()->create();
        $service = app(AnalyticsServiceInterface::class);

        $from = CarbonImmutable::today()->subDays(2);
        $to = CarbonImmutable::today();

        $first = $service->fetchDailyTraffic($tenant, $from, $to);
        $second = $service->fetchDailyTraffic($tenant, $from, $to);

        $this->assertCount(3, $first);
        $this->assertSame($first, $second);
        $this->assertArrayHasKey('sessions', $first[0]);
    }

    /**
     * Ensure Ga4AnalyticsService fails fast when a tenant has ga4_property_id but credentials are missing.
     */
    public function test_ga4_service_throws_when_credentials_missing(): void
    {
        Config::set('services.analytics.ga4_credentials_path', null);
        $tenant = Tenant::factory()->create(['ga4_property_id' => '123456789']);

        $this->expectException(RuntimeException::class);

        (new Ga4AnalyticsService)->fetchDailyTraffic(
            $tenant,
            CarbonImmutable::today()->subDay(),
            CarbonImmutable::today(),
        );
    }

    /**
     * Ensure stats:sync dispatches unique jobs only for active tenants and SyncTenantStatsJob upserts cleanly.
     */
    public function test_stats_sync_command_and_job_upsert_without_duplicates(): void
    {
        Queue::fake();

        $activeTenant = Tenant::factory()->create(['is_active' => true]);
        Tenant::factory()->create(['is_active' => false]);

        $this->artisan('stats:sync')->assertSuccessful();

        Queue::assertPushed(SyncTenantStatsJob::class, 1);
        Queue::assertPushed(SyncTenantStatsJob::class, fn (SyncTenantStatsJob $job): bool => $job->tenantId === $activeTenant->id);

        // Execute job synchronously twice and ensure no duplicate daily rows are created.
        Campaign::factory()->create([
            'tenant_id' => $activeTenant->id,
            'status' => CampaignStatus::Active,
        ]);

        $job = new SyncTenantStatsJob($activeTenant->id);
        app()->call([$job, 'handle']);
        app()->call([$job, 'handle']);

        $this->assertSame(2, AnalyticsStatDaily::query()->forTenant($activeTenant)->count());
        $this->assertDatabaseCount('ad_stats_daily', 2);
    }

    /**
     * Ensure MetaMarketingApiService parses Graph API daily insights into integer cents and lead counts.
     */
    public function test_meta_marketing_api_service_parses_graph_insights(): void
    {
        Config::set('services.ad_stats.driver', 'meta');
        Config::set('services.meta.access_token', 'fake-token');

        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'data' => [
                    [
                        'date_start' => '2026-12-02',
                        'spend' => '42.75',
                        'impressions' => '1850',
                        'clicks' => '44',
                        'actions' => [
                            ['action_type' => 'link_click', 'value' => '44'],
                            ['action_type' => 'lead', 'value' => '3'],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $tenant = Tenant::factory()->create();
        $campaign = Campaign::factory()->create([
            'tenant_id' => $tenant->id,
            'meta_campaign_id' => 'camp_123',
        ]);

        $stats = app(AdPlatformServiceInterface::class)->fetchDailyStats(
            $campaign,
            CarbonImmutable::parse('2026-12-02'),
            CarbonImmutable::parse('2026-12-02'),
        );

        $this->assertCount(1, $stats);
        $this->assertSame(4275, $stats[0]['spend_cents']);
        $this->assertSame(1850, $stats[0]['impressions']);
        $this->assertSame(44, $stats[0]['clicks']);
        $this->assertSame(3, $stats[0]['leads_count']);
    }
}
