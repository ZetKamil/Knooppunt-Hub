<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Contracts\AdPlatformServiceInterface;
use App\Enums\AdPlatform;
use App\Enums\CampaignStatus;
use App\Enums\CampaignType;
use App\Http\Controllers\Controller;
use App\Models\AdStatDaily;
use App\Models\AgencyUpdate;
use App\Models\Campaign;
use App\Models\Tenant;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Handles Super Admin operations on a tenant: campaigns, manual ad stats, agency updates, and sync.
 */
class TenantOperationsController extends Controller
{
    /**
     * Create a new campaign for the given tenant.
     */
    public function storeCampaign(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'meta_campaign_id' => ['nullable', 'string', 'max:64'],
            'platform' => ['required', 'string', Rule::enum(AdPlatform::class)],
            'type' => ['required', 'string', Rule::enum(CampaignType::class)],
            'status' => ['required', 'string', Rule::enum(CampaignStatus::class)],
        ]);

        $campaign = new Campaign;
        $campaign->tenant_id = $tenant->id;
        $campaign->fill($validated);
        $campaign->save();

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', 'Kampania została dodana.');
    }

    /**
     * Upsert daily ad statistics for a campaign (converting EUR input safely to integer cents).
     */
    public function storeAdStat(Request $request, Tenant $tenant, Campaign $campaign): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'spend_eur' => ['required', 'numeric', 'min:0', 'max:100000'],
            'impressions' => ['required', 'integer', 'min:0'],
            'clicks' => ['required', 'integer', 'min:0'],
            'leads' => ['required', 'integer', 'min:0'],
        ]);

        $spendCents = (int) round(((float) $validated['spend_eur']) * 100);

        AdStatDaily::query()->updateOrCreate(
            [
                'campaign_id' => $campaign->id,
                'date' => CarbonImmutable::parse($validated['date'])->toDateString(),
            ],
            [
                'spend_cents' => $spendCents,
                'impressions' => (int) $validated['impressions'],
                'clicks' => (int) $validated['clicks'],
                'leads' => (int) $validated['leads'],
            ],
        );

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', 'Statystyki dzienne zostały zapisane.');
    }

    /**
     * Publish a Dutch Agency Update ("Wat wij deze week voor jou deden") for the tenant.
     */
    public function storeAgencyUpdate(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'published_at' => ['nullable', 'date'],
        ]);

        $update = new AgencyUpdate;
        $update->tenant_id = $tenant->id;
        $update->fill([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'published_at' => isset($validated['published_at'])
                ? CarbonImmutable::parse($validated['published_at'])
                : now(),
        ]);
        $update->save();

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', 'Wpis w Dzienniku Agencji został opublikowany.');
    }

    /**
     * Manually sync yesterday and today's stats for all active campaigns of the tenant via Strategy service.
     */
    public function syncStats(Tenant $tenant, AdPlatformServiceInterface $adPlatform): RedirectResponse
    {
        $to = CarbonImmutable::today();
        $from = $to->subDay();
        $syncedRows = 0;

        $campaigns = $tenant->campaigns()
            ->where('status', CampaignStatus::Active)
            ->get();

        foreach ($campaigns as $campaign) {
            foreach ($adPlatform->fetchDailyStats($campaign, $from, $to) as $stat) {
                AdStatDaily::query()->updateOrCreate(
                    [
                        'campaign_id' => $campaign->id,
                        'date' => $stat['date'],
                    ],
                    [
                        'spend_cents' => $stat['spend_cents'],
                        'impressions' => $stat['impressions'],
                        'clicks' => $stat['clicks'],
                        'leads' => $stat['leads_count'],
                    ],
                );
                $syncedRows++;
            }
        }

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', "Zsynchronizowano {$syncedRows} rekordów statystyk.");
    }
}
