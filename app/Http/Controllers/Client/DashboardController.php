<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Enums\AdPlatform;
use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Models\AdStatDaily;
use App\Models\AgencyUpdate;
use App\Models\AnalyticsStatDaily;
use App\Models\Campaign;
use App\Models\Lead;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Number;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Serves the tenant-scoped Executive Dashboard with KPI aggregates and deferred chart/feed data.
 */
class DashboardController extends Controller
{
    /**
     * Render the client dashboard for the selected reporting window (7, 14, or 30 days).
     */
    public function __invoke(Request $request): Response
    {
        Gate::authorize('viewAny', Lead::class);

        $requestedDays = $request->integer('days', 30);
        // Whitelist period options to prevent unbounded date-range loops from crafted query strings.
        $days = in_array($requestedDays, [7, 14, 30], true) ? $requestedDays : 30;

        $selectedPlatform = AdPlatform::tryFrom($request->string('platform')->value())?->value;
        $selectedCampaignId = $request->integer('campaign_id') ?: null;

        $to = CarbonImmutable::today();
        $from = $to->subDays($days - 1);

        $availablePlatforms = Campaign::query()
            ->select('platform')
            ->distinct()
            ->pluck('platform')
            ->filter()
            ->map(fn (AdPlatform $platform): array => [
                'value' => $platform->value,
                'label' => $platform->label(),
            ])
            ->values()
            ->all();

        $campaigns = Campaign::query()
            ->select(['id', 'name', 'platform'])
            ->orderBy('name')
            ->get()
            ->map(fn (Campaign $campaign): array => [
                'id' => $campaign->id,
                'name' => $campaign->name,
                'platform_label' => $campaign->platform?->label(),
            ])
            ->values()
            ->all();

        $urgentLeads = Lead::query()
            ->select(['id', 'tenant_id', 'campaign_id', 'full_name', 'phone', 'email', 'source', 'created_at'])
            ->with(['campaign:id,name'])
            ->where('status', LeadStatus::New)
            ->when(
                $selectedPlatform !== null || $selectedCampaignId !== null,
                fn ($q) => $q->whereIn('campaign_id', $this->filteredCampaignIds($selectedPlatform, $selectedCampaignId)),
            )
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Lead $lead): array => [
                'id' => $lead->id,
                'full_name' => $lead->full_name,
                'phone' => $lead->phone,
                'email' => $lead->email,
                'source' => $lead->source,
                'campaign_name' => $lead->campaign?->name,
                'created_at_human' => $lead->created_at?->diffForHumans(),
            ])
            ->values();

        return Inertia::render('Dashboard', [
            'days' => $days,
            'selectedPlatform' => $selectedPlatform,
            'selectedCampaignId' => $selectedCampaignId,
            'platforms' => $availablePlatforms,
            'campaigns' => $campaigns,
            'kpis' => $this->buildKpis($from, $to, $selectedPlatform, $selectedCampaignId),
            'urgentLeads' => $urgentLeads,
            'chartSeries' => Inertia::defer(fn (): array => $this->buildChartSeries($from, $to, $selectedPlatform, $selectedCampaignId)),
            'hasGa4' => $request->user()?->tenant?->ga4_property_id !== null || ($request->user()?->isSuperAdmin() ?? false),
            'analyticsSeries' => Inertia::defer(fn (): array => $this->buildAnalyticsSeries($from, $to)),
            'agencyUpdates' => Inertia::defer(fn (): array => $this->fetchAgencyUpdates()),
        ]);
    }

    /**
     * Compute period KPI totals in integer cents and format monetary values for nl_BE.
     *
     * @return array{
     *     total_spend_cents: int,
     *     total_spend_formatted: string,
     *     leads_count: int,
     *     cpl_cents: int,
     *     cpl_formatted: string,
     *     contacted_count: int,
     *     won_count: int,
     *     ltv_cents: int,
     *     ltv_formatted: string,
     *     cac_cents: int,
     *     cac_formatted: string,
     *     net_return_cents: int,
     *     net_return_formatted: string,
     * }
     */
    private function buildKpis(
        CarbonImmutable $from,
        CarbonImmutable $to,
        ?string $platform,
        ?int $campaignId,
    ): array {
        // Subquery inherits Campaign's TenantScope so ad_stats_daily stays strictly tenant-isolated.
        $tenantCampaignIds = $this->filteredCampaignIds($platform, $campaignId);

        $totalSpendCents = (int) AdStatDaily::query()
            ->whereIn('campaign_id', $tenantCampaignIds)
            ->whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $to->toDateString())
            ->sum('spend_cents');

        $periodLeads = Lead::query()
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->when(
                $platform !== null || $campaignId !== null,
                fn (Builder $q) => $q->whereIn('campaign_id', $this->filteredCampaignIds($platform, $campaignId)),
            );

        $leadsCount = (clone $periodLeads)->count();
        $contactedCount = (clone $periodLeads)
            ->whereIn('status', [LeadStatus::Contacted, LeadStatus::Qualified, LeadStatus::Won])
            ->count();

        $wonStats = (clone $periodLeads)
            ->where('status', LeadStatus::Won)
            ->selectRaw('COUNT(*) as won_count, COALESCE(SUM(estimated_value_cents), 0) as ltv_cents')
            ->first();

        $wonCount = (int) ($wonStats?->won_count ?? 0);
        $ltvCents = (int) ($wonStats?->ltv_cents ?? 0);

        $cplCents = $leadsCount > 0 ? (int) round($totalSpendCents / $leadsCount) : 0;
        $cacCents = $wonCount > 0 ? (int) round($totalSpendCents / $wonCount) : 0;
        $netReturnCents = $ltvCents - $totalSpendCents;

        return [
            'total_spend_cents' => $totalSpendCents,
            'total_spend_formatted' => $this->formatEuro($totalSpendCents),
            'leads_count' => $leadsCount,
            'cpl_cents' => $cplCents,
            'cpl_formatted' => $this->formatEuro($cplCents),
            'contacted_count' => $contactedCount,
            'won_count' => $wonCount,
            'ltv_cents' => $ltvCents,
            'ltv_formatted' => $this->formatEuro($ltvCents),
            'cac_cents' => $cacCents,
            'cac_formatted' => $wonCount > 0 ? $this->formatEuro($cacCents) : '—',
            'net_return_cents' => $netReturnCents,
            'net_return_formatted' => $this->formatEuro($netReturnCents),
        ];
    }

    /**
     * Build a continuous daily series of ad spend and CRM leads for Chart.js.
     *
     * @return list<array{date: string, label: string, spend_cents: int, leads_count: int}>
     */
    private function buildChartSeries(
        CarbonImmutable $from,
        CarbonImmutable $to,
        ?string $platform,
        ?int $campaignId,
    ): array {
        $tenantCampaignIds = $this->filteredCampaignIds($platform, $campaignId);

        $dailySpend = AdStatDaily::query()
            ->whereIn('campaign_id', $tenantCampaignIds)
            ->whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $to->toDateString())
            ->selectRaw('DATE(date) as stat_date, COALESCE(SUM(spend_cents), 0) as total_spend_cents')
            ->groupBy('stat_date')
            ->pluck('total_spend_cents', 'stat_date');

        $dailyLeads = Lead::query()
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->when(
                $platform !== null || $campaignId !== null,
                fn (Builder $q) => $q->whereIn('campaign_id', $this->filteredCampaignIds($platform, $campaignId)),
            )
            ->selectRaw('DATE(created_at) as lead_date, COUNT(*) as total_leads')
            ->groupBy('lead_date')
            ->pluck('total_leads', 'lead_date');

        $series = [];
        $current = $from->startOfDay();
        $end = $to->startOfDay();

        // Fill missing days with zeroes so Chart.js renders an unbroken time axis.
        while ($current->lessThanOrEqualTo($end)) {
            $dateKey = $current->toDateString();

            $series[] = [
                'date' => $dateKey,
                'label' => $current->format('d/m'),
                'spend_cents' => (int) ($dailySpend[$dateKey] ?? 0),
                'leads_count' => (int) ($dailyLeads[$dateKey] ?? 0),
            ];

            $current = $current->addDay();
        }

        return $series;
    }

    /**
     * Build a tenant-scoped campaign ID subquery filtered by optional platform and campaign ID.
     */
    private function filteredCampaignIds(?string $platform, ?int $campaignId): Builder
    {
        return Campaign::query()
            ->select('id')
            ->when($platform !== null, fn (Builder $q) => $q->where('platform', $platform))
            ->when($campaignId !== null, fn (Builder $q) => $q->where('id', $campaignId));
    }

    /**
     * Fetch the latest published Agency Updates ("Wat wij deze week voor jou deden").
     *
     * @return list<array{id: int, title: string, description: string, author_name: string|null, published_at_human: string|null}>
     */
    private function fetchAgencyUpdates(): array
    {
        return AgencyUpdate::query()
            ->select(['id', 'user_id', 'title', 'description', 'published_at'])
            ->with(['user:id,name'])
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->limit(10)
            ->get()
            ->map(fn (AgencyUpdate $update): array => [
                'id' => $update->id,
                'title' => $update->title,
                'description' => $update->description,
                'author_name' => $update->user?->name,
                'published_at_human' => $update->published_at?->format('d/m/Y'),
            ])
            ->values()
            ->all();
    }

    /**
     * Build a continuous daily series of GA4 website traffic for the current tenant.
     *
     * @return list<array{date: string, label: string, users: int, sessions: int, conversions: int}>
     */
    private function buildAnalyticsSeries(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $daily = AnalyticsStatDaily::query()
            ->whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $to->toDateString())
            ->selectRaw('DATE(date) as stat_date, COALESCE(SUM(users), 0) as total_users, COALESCE(SUM(sessions), 0) as total_sessions, COALESCE(SUM(conversions), 0) as total_conversions')
            ->groupBy('stat_date')
            ->get()
            ->keyBy('stat_date');

        $series = [];
        $current = $from->startOfDay();
        $end = $to->startOfDay();

        while ($current->lessThanOrEqualTo($end)) {
            $dateKey = $current->toDateString();
            $row = $daily->get($dateKey);

            $series[] = [
                'date' => $dateKey,
                'label' => $current->format('d/m'),
                'users' => (int) ($row?->total_users ?? 0),
                'sessions' => (int) ($row?->total_sessions ?? 0),
                'conversions' => (int) ($row?->total_conversions ?? 0),
            ];

            $current = $current->addDay();
        }

        return $series;
    }

    /**
     * Format integer euro cents into Belgian Dutch currency notation.
     */
    private function formatEuro(int $cents): string
    {
        return Number::currency($cents / 100, in: 'EUR', locale: 'nl_BE');
    }
}
