<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\AdPlatformServiceInterface;
use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\AdStatDaily;
use App\Models\AgencyUpdate;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Verifies the Strategy ad platform binding, Executive Dashboard KPIs, deferred props, and tenant isolation.
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure the container resolves MockAdPlatformService and returns deterministic daily stats.
     */
    public function test_mock_ad_platform_service_is_bound_and_deterministic(): void
    {
        $tenant = Tenant::factory()->create();
        $campaign = Campaign::factory()->create(['tenant_id' => $tenant->id]);

        $service = app(AdPlatformServiceInterface::class);
        $from = CarbonImmutable::today()->subDays(2);
        $to = CarbonImmutable::today();

        $firstRun = $service->fetchDailyStats($campaign, $from, $to);
        $secondRun = $service->fetchDailyStats($campaign, $from, $to);

        $this->assertCount(3, $firstRun);
        $this->assertSame($firstRun, $secondRun);
        $this->assertArrayHasKey('spend_cents', $firstRun[0]);
        $this->assertSame([], $service->fetchDailyStats($campaign, $to, $from));
    }

    /**
     * Ensure unauthenticated visitors are redirected to login.
     */
    public function test_guests_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    /**
     * Verify KPI math (spend, CPL, CAC, LTV, net return), period whitelisting, deferred props, and tenant isolation.
     */
    public function test_dashboard_computes_tenant_isolated_kpis_and_deferred_props(): void
    {
        $tenantA = Tenant::factory()->create(['is_active' => true]);
        $userA = User::factory()->create([
            'tenant_id' => $tenantA->id,
            'role' => UserRole::Client,
        ]);
        $campaignA = Campaign::factory()->create(['tenant_id' => $tenantA->id]);

        // Tenant A: €100.00 spend, 2 leads (1 Won worth €1,500.00, 1 New).
        AdStatDaily::factory()->create([
            'campaign_id' => $campaignA->id,
            'date' => CarbonImmutable::today()->toDateString(),
            'spend_cents' => 10_000,
            'impressions' => 1000,
            'clicks' => 25,
            'leads' => 2,
        ]);

        Lead::factory()->create([
            'tenant_id' => $tenantA->id,
            'campaign_id' => $campaignA->id,
            'status' => LeadStatus::Won,
            'estimated_value_cents' => 150_000,
            'full_name' => 'Jan Peeters',
        ]);

        Lead::factory()->create([
            'tenant_id' => $tenantA->id,
            'campaign_id' => $campaignA->id,
            'status' => LeadStatus::New,
            'full_name' => 'Pieter Janssens',
        ]);

        AgencyUpdate::factory()->create([
            'tenant_id' => $tenantA->id,
            'user_id' => $userA->id,
            'title' => 'Nieuwe Meta campagne gelanceerd',
            'published_at' => now(),
        ]);

        // Tenant B noise that must NEVER leak into Tenant A's dashboard.
        $tenantB = Tenant::factory()->create(['is_active' => true]);
        $campaignB = Campaign::factory()->create(['tenant_id' => $tenantB->id]);
        AdStatDaily::factory()->create([
            'campaign_id' => $campaignB->id,
            'date' => CarbonImmutable::today()->toDateString(),
            'spend_cents' => 99_900,
        ]);
        Lead::factory()->create([
            'tenant_id' => $tenantB->id,
            'campaign_id' => $campaignB->id,
            'status' => LeadStatus::New,
            'full_name' => 'Secret Competitor Lead',
        ]);
        AgencyUpdate::factory()->create([
            'tenant_id' => $tenantB->id,
            'title' => 'Secret Competitor Update',
            'published_at' => now(),
        ]);

        // Passing an invalid ?days=999 must fall back safely to 30 days.
        $response = $this->actingAs($userA)->get(route('dashboard', ['days' => 999]));

        $response->assertOk()->assertInertia(
            fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('days', 30)
                ->where('kpis.total_spend_cents', 10_000)
                ->where('kpis.leads_count', 2)
                ->where('kpis.cpl_cents', 5_000)
                ->where('kpis.won_count', 1)
                ->where('kpis.ltv_cents', 150_000)
                ->where('kpis.cac_cents', 10_000)
                ->where('kpis.net_return_cents', 140_000)
                ->has('urgentLeads', 1)
                ->where('urgentLeads.0.full_name', 'Pieter Janssens')
                ->missing('chartSeries')
                ->missing('agencyUpdates')
                ->loadDeferredProps(
                    fn (Assert $reload) => $reload
                        ->has('chartSeries', 30)
                        ->has('agencyUpdates', 1)
                        ->where('agencyUpdates.0.title', 'Nieuwe Meta campagne gelanceerd')
                )
        );
    }
}
