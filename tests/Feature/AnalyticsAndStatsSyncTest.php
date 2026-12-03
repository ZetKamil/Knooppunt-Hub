<?php

declare(strict_types=1);

namespace Tests\Feature;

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
}
