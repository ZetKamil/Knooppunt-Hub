<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\UpdateReportScheduleRequest;
use App\Models\ReportSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Allows client tenants to customize automated report days, delivery hour, recipients, and sections.
 */
class ReportScheduleController extends Controller
{
    /**
     * Display the tenant's automated report schedule settings.
     */
    public function edit(Request $request): Response
    {
        Gate::authorize('viewAny', ReportSchedule::class);

        $tenant = $request->user()->tenant;
        abort_if($tenant === null, 403);

        $schedule = ReportSchedule::query()
            ->forTenant($tenant)
            ->first();

        if ($schedule !== null) {
            Gate::authorize('view', $schedule);
        }

        $defaultRecipients = $tenant->notification_email ? [$tenant->notification_email] : [];

        return Inertia::render('Client/Settings/Reports', [
            'schedule' => [
                'is_enabled' => $schedule?->is_enabled ?? true,
                'days_of_week' => $schedule?->days_of_week ?? ['mon'],
                'send_hour' => $schedule?->send_hour ?? 8,
                'recipients' => $schedule?->recipients ?? $defaultRecipients,
                'sections' => $schedule?->sections ?? ['kpis', 'urgent_leads', 'agency_updates'],
                'last_sent_at_human' => $schedule?->last_sent_at?->format('d/m/Y H:i'),
            ],
            'defaultEmail' => $tenant->notification_email,
        ]);
    }

    /**
     * Persist updated report schedule preferences for the authenticated client's tenant.
     */
    public function update(UpdateReportScheduleRequest $request): RedirectResponse
    {
        $tenant = $request->user()->tenant;
        abort_if($tenant === null, 403);

        $schedule = ReportSchedule::query()
            ->forTenant($tenant)
            ->first();

        if ($schedule === null) {
            $schedule = new ReportSchedule;
            // Assign tenant_id explicitly because it is intentionally excluded from #[Fillable].
            $schedule->tenant_id = $tenant->id;
        } else {
            Gate::authorize('update', $schedule);
        }

        $validated = $request->validated();
        $schedule->fill([
            'is_enabled' => $validated['is_enabled'],
            'days_of_week' => array_values(array_unique($validated['days_of_week'])),
            'send_hour' => (int) $validated['send_hour'],
            'recipients' => array_values(array_unique($validated['recipients'])),
            'sections' => array_values(array_unique($validated['sections'])),
        ]);
        $schedule->save();

        return redirect()
            ->route('settings.reports.edit')
            ->with('success', 'Rapportage-instellingen opgeslagen.');
    }
}
