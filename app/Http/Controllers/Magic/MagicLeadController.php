<?php

declare(strict_types=1);

namespace App\Http\Controllers\Magic;

use App\Actions\Leads\UpdateLeadStatusAction;
use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Serves the passwordless signed Magic Link triage card for mobile lead handling.
 */
class MagicLeadController extends Controller
{
    /**
     * Render the mobile triage card (GET is strictly read-only to remain safe from email link prefetchers).
     */
    public function show(Lead $lead): Response
    {
        $lead->load(['tenant', 'activities' => fn ($q) => $q->latest()]);

        abort_unless($lead->tenant && $lead->tenant->is_active, 403);

        return Inertia::render('Magic/LeadTriage', [
            'tenantName' => $lead->tenant->name,
            'lead' => [
                'id' => $lead->id,
                'full_name' => $lead->full_name,
                'phone' => $lead->phone,
                'email' => $lead->email,
                'status' => $lead->status->value,
                'status_label' => $lead->status->label(),
                'extra_data' => $lead->extra_data ?? [],
                'whatsapp_opt_in' => $lead->whatsapp_opt_in,
                'created_at' => $lead->created_at?->format('d/m/Y H:i'),
                'activities' => $lead->activities->map(fn (LeadActivity $activity) => [
                    'id' => $activity->id,
                    'type_label' => $activity->type->label(),
                    'content' => $activity->content,
                    'created_at' => $activity->created_at?->format('d/m H:i'),
                ]),
            ],
            'statuses' => collect(LeadStatus::cases())->map(fn (LeadStatus $s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ]),
            'updateUrl' => URL::temporarySignedRoute('leads.magic-link.update', now()->addDays(7), ['lead' => $lead->id]),
            'noteUrl' => URL::temporarySignedRoute('leads.magic-link.note', now()->addDays(7), ['lead' => $lead->id]),
        ]);
    }

    /**
     * Update the lead status via a signed PATCH request from the Magic Link card.
     */
    public function update(Request $request, Lead $lead, UpdateLeadStatusAction $action): RedirectResponse
    {
        $lead->load('tenant');
        abort_unless($lead->tenant && $lead->tenant->is_active, 403);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(LeadStatus::class)],
        ]);

        $action->execute($lead, LeadStatus::from($validated['status']));

        return back()->with('success', 'Status bijgewerkt.');
    }

    /**
     * Store a quick note on the lead timeline via a signed POST request.
     */
    public function storeNote(Request $request, Lead $lead): RedirectResponse
    {
        $lead->load('tenant');
        abort_unless($lead->tenant && $lead->tenant->is_active, 403);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        LeadActivity::create([
            'lead_id' => $lead->id,
            'type' => LeadActivityType::Note,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Notitie opgeslagen.');
    }
}
