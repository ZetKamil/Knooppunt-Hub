<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\LeadStatus;
use App\Mail\WeeklyDigestMail;
use App\Models\AdStatDaily;
use App\Models\AgencyUpdate;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\ReportSchedule;
use App\Models\Tenant;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Number;

/**
 * Queues scheduled executive digest emails for active client tenants matching the current day and hour.
 */
class SendWeeklyDigestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:weekly-digest {--force : Send to all active tenants regardless of day/hour schedule}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Queue scheduled executive performance digest emails for active client tenants';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = CarbonImmutable::now();
        $currentDay = strtolower($now->format('D')); // mon, tue, wed, thu, fri, sat, sun
        $currentHour = $now->hour;
        $force = (bool) $this->option('force');

        $to = $now->startOfDay();
        $from = $to->subDays(6);
        $dashboardUrl = route('dashboard');
        $queuedCount = 0;

        Tenant::query()
            ->select(['id', 'name', 'notification_email'])
            ->with(['reportSchedule'])
            ->where('is_active', true)
            ->chunkById(50, function (Collection $tenants) use ($now, $currentDay, $currentHour, $force, $from, $to, $dashboardUrl, &$queuedCount): void {
                foreach ($tenants as $tenant) {
                    $schedule = $tenant->reportSchedule;

                    if (! $force && ! $this->shouldSendNow($tenant, $schedule, $currentDay, $currentHour, $now)) {
                        continue;
                    }

                    $recipients = $this->resolveRecipients($tenant, $schedule);
                    if ($recipients === []) {
                        continue;
                    }

                    $sections = $schedule?->sections ?: ['kpis', 'urgent_leads', 'agency_updates'];
                    $summary = $this->buildTenantSummary($tenant, $from, $to, $sections);

                    Mail::to($recipients)->queue(
                        new WeeklyDigestMail(
                            tenantName: $tenant->name,
                            dashboardUrl: $dashboardUrl,
                            summary: $summary,
                        )
                    );

                    if ($schedule !== null) {
                        $schedule->forceFill(['last_sent_at' => $now])->save();
                    }

                    $queuedCount++;
                }
            });

        // Log only aggregate count—never log tenant notification emails (PII).
        Log::info('Scheduled executive digests queued.', [
            'tenants_count' => $queuedCount,
        ]);

        $this->info("Queued executive digest for {$queuedCount} active tenant(s).");

        return self::SUCCESS;
    }

    /**
     * Determine whether a tenant should receive a digest in the current day/hour window.
     */
    private function shouldSendNow(
        Tenant $tenant,
        ?ReportSchedule $schedule,
        string $currentDay,
        int $currentHour,
        CarbonImmutable $now,
    ): bool {
        // Tenants without custom settings default to Monday 08:00.
        if ($schedule === null) {
            return $currentDay === 'mon' && $currentHour === 8 && $tenant->notification_email !== null;
        }

        if (! $schedule->is_enabled) {
            return false;
        }

        if ($schedule->send_hour !== $currentHour) {
            return false;
        }

        if (! in_array($currentDay, $schedule->days_of_week ?? [], true)) {
            return false;
        }

        // Prevent duplicate sends if cron or manual invocation runs twice within the same hour.
        if ($schedule->last_sent_at?->isSameHour($now)) {
            return false;
        }

        return true;
    }

    /**
     * Resolve deduplicated email recipients from the schedule or fall back to tenant notification_email.
     *
     * @return list<string>
     */
    private function resolveRecipients(Tenant $tenant, ?ReportSchedule $schedule): array
    {
        $raw = $schedule?->recipients;

        if (is_array($raw) && count($raw) > 0) {
            return array_values(array_unique(array_filter($raw, fn ($email): bool => is_string($email) && $email !== '')));
        }

        return $tenant->notification_email ? [$tenant->notification_email] : [];
    }

    /**
     * Compute the 7-day KPI and agency update summary for a single tenant using single-pass SQL aggregates.
     *
     * @param  list<string>  $sections
     * @return array{
     *     spend_formatted: string,
     *     leads_count: int,
     *     cpl_formatted: string,
     *     unhandled_new_count: int,
     *     agency_updates: list<array{title: string, published_at: string|null}>,
     *     sections: list<string>,
     * }
     */
    private function buildTenantSummary(Tenant $tenant, CarbonImmutable $from, CarbonImmutable $to, array $sections): array
    {
        $spendCents = 0;
        $leadsCount = 0;
        $unhandledNewCount = 0;

        if (in_array('kpis', $sections, true) || in_array('urgent_leads', $sections, true)) {
            // Single-pass conditional aggregation keeps 100k+ lead tables fast via tenant_id composite indexes.
            $leadStats = Lead::query()
                ->forTenant($tenant)
                ->selectRaw(
                    'SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as period_leads_count, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as unhandled_new_count',
                    [$from->startOfDay(), $to->endOfDay(), LeadStatus::New->value]
                )
                ->first();

            $leadsCount = (int) ($leadStats?->period_leads_count ?? 0);
            $unhandledNewCount = (int) ($leadStats?->unhandled_new_count ?? 0);
        }

        if (in_array('kpis', $sections, true)) {
            $campaignIds = Campaign::query()
                ->forTenant($tenant)
                ->select('id');

            $spendCents = (int) AdStatDaily::query()
                ->whereIn('campaign_id', $campaignIds)
                ->whereDate('date', '>=', $from->toDateString())
                ->whereDate('date', '<=', $to->toDateString())
                ->sum('spend_cents');
        }

        $cplCents = $leadsCount > 0 ? (int) round($spendCents / $leadsCount) : 0;

        $agencyUpdates = [];
        if (in_array('agency_updates', $sections, true)) {
            $agencyUpdates = AgencyUpdate::query()
                ->forTenant($tenant)
                ->select(['id', 'title', 'published_at'])
                ->whereNotNull('published_at')
                ->latest('published_at')
                ->limit(3)
                ->get()
                ->map(fn (AgencyUpdate $update): array => [
                    'title' => $update->title,
                    'published_at' => $update->published_at?->format('d/m/Y'),
                ])
                ->values()
                ->all();
        }

        return [
            'spend_formatted' => Number::currency($spendCents / 100, in: 'EUR', locale: 'nl_BE'),
            'leads_count' => $leadsCount,
            'cpl_formatted' => Number::currency($cplCents / 100, in: 'EUR', locale: 'nl_BE'),
            'unhandled_new_count' => $unhandledNewCount,
            'agency_updates' => $agencyUpdates,
            'sections' => $sections,
        ];
    }
}
