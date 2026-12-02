<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Actions\Leads\UpdateLeadStatusAction;
use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Manages client-portal Mini-CRM operations for tenant-scoped leads.
 */
class LeadController extends Controller
{
    /**
     * Display a filtered, paginated list of leads belonging to the current tenant.
     */
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Lead::class);

        $status = $request->string('status')->trim()->value() ?: null;
        $campaignId = $request->integer('campaign_id') ?: null;
        $search = $request->string('search')->trim()->value() ?: null;

        // Whitelist sortable columns to prevent arbitrary column / SQL injection via query string.
        $allowedSorts = ['created_at', 'full_name', 'status', 'estimated_value_cents'];
        $sort = in_array($request->string('sort')->value(), $allowedSorts, true)
            ? $request->string('sort')->value()
            : 'created_at';
        $direction = $request->string('direction')->value() === 'asc' ? 'asc' : 'desc';

        $leads = Lead::query()
            ->select([
                'id',
                'tenant_id',
                'campaign_id',
                'full_name',
                'phone',
                'email',
                'source',
                'status',
                'estimated_value_cents',
                'whatsapp_opt_in',
                'gdpr_talent_pool_consent',
                'created_at',
            ])
            ->with(['campaign:id,name'])
            ->when($status !== null, fn ($q) => $q->where('status', $status))
            ->when($campaignId !== null, fn ($q) => $q->where('campaign_id', $campaignId))
            ->when($search !== null, function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Lead $lead) => [
                'id' => $lead->id,
                'full_name' => $lead->full_name,
                'phone' => $lead->phone,
                'email' => $lead->email,
                'source' => $lead->source,
                'status' => $lead->status->value,
                'status_label' => $lead->status->label(),
                'estimated_value_cents' => $lead->estimated_value_cents,
                'campaign_name' => $lead->campaign?->name,
                'created_at' => $lead->created_at?->format('d/m/Y H:i'),
            ]);

        return Inertia::render('Client/Leads/Index', [
            'leads' => $leads,
            'filters' => [
                'status' => $status,
                'campaign_id' => $campaignId,
                'search' => $search,
                'sort' => $sort,
                'direction' => $direction,
            ],
            'statuses' => collect(LeadStatus::cases())->map(fn (LeadStatus $s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ]),
            'campaigns' => Campaign::query()->select(['id', 'name'])->orderBy('name')->get(),
        ]);
    }

    /**
     * Show lead details, activity timeline, and preconfigured Dutch quick-reply templates.
     */
    public function show(Lead $lead): Response
    {
        Gate::authorize('view', $lead);

        $lead->load([
            'campaign:id,name',
            'activities' => fn ($q) => $q->with('user:id,name')->latest(),
        ]);

        return Inertia::render('Client/Leads/Show', [
            'lead' => [
                'id' => $lead->id,
                'full_name' => $lead->full_name,
                'phone' => $lead->phone,
                'email' => $lead->email,
                'source' => $lead->source,
                'status' => $lead->status->value,
                'status_label' => $lead->status->label(),
                'estimated_value_cents' => $lead->estimated_value_cents,
                'extra_data' => $lead->extra_data ?? [],
                'gdpr_talent_pool_consent' => $lead->gdpr_talent_pool_consent,
                'whatsapp_opt_in' => $lead->whatsapp_opt_in,
                'expires_at' => $lead->expires_at?->format('d/m/Y'),
                'campaign_name' => $lead->campaign?->name,
                'created_at' => $lead->created_at?->format('d/m/Y H:i'),
                'activities' => $lead->activities->map(fn (LeadActivity $activity) => [
                    'id' => $activity->id,
                    'type_label' => $activity->type->label(),
                    'content' => $activity->content,
                    'author' => $activity->user?->name ?? 'Systeem / Magic Link',
                    'created_at' => $activity->created_at?->format('d/m/Y H:i'),
                ]),
            ],
            'statuses' => collect(LeadStatus::cases())->map(fn (LeadStatus $s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ]),
            'quickReplies' => config('quick_replies', []),
        ]);
    }

    /**
     * Update lead pipeline status and estimated ROI value (in integer cents).
     */
    public function update(Request $request, Lead $lead, UpdateLeadStatusAction $action): RedirectResponse
    {
        Gate::authorize('update', $lead);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(LeadStatus::class)],
            'estimated_value_cents' => ['nullable', 'integer', 'min:0'],
        ]);

        $action->execute(
            lead: $lead,
            newStatus: LeadStatus::from($validated['status']),
            actor: $request->user(),
            estimatedValueCents: isset($validated['estimated_value_cents']) ? (int) $validated['estimated_value_cents'] : null,
        );

        return back()->with('success', 'Lead bijgewerkt.');
    }

    /**
     * Append a manual note by the authenticated client or agency user.
     */
    public function storeNote(Request $request, Lead $lead): RedirectResponse
    {
        Gate::authorize('update', $lead);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        LeadActivity::create([
            'lead_id' => $lead->id,
            'user_id' => $request->user()?->id,
            'type' => LeadActivityType::Note,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Notitie opgeslagen.');
    }

    /**
     * Log a 1-tap WhatsApp/SMS quick reply and automatically advance New leads to Contacted.
     */
    public function logQuickReply(Request $request, Lead $lead, UpdateLeadStatusAction $action): RedirectResponse
    {
        Gate::authorize('update', $lead);

        $validated = $request->validate([
            'channel' => ['required', Rule::in(['whatsapp', 'sms', 'copy'])],
            'label' => ['required', 'string', 'max:120'],
        ]);

        LeadActivity::create([
            'lead_id' => $lead->id,
            'user_id' => $request->user()?->id,
            'type' => LeadActivityType::Note,
            'content' => "Quick reply ({$validated['channel']}): {$validated['label']}",
        ]);

        if ($lead->status === LeadStatus::New) {
            $action->execute($lead, LeadStatus::Contacted, $request->user());
        }

        return back()->with('success', 'Reactie gelogd.');
    }
}
