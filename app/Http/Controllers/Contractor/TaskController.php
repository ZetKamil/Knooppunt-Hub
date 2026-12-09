<?php

declare(strict_types=1);

namespace App\Http\Controllers\Contractor;

use App\Enums\FulfillmentTaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContractorTaskResource;
use App\Models\FulfillmentTask;
use App\Models\Scopes\TenantScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Isolated workspace for external Contractors showing only their assigned fulfillment tasks.
 */
class TaskController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', FulfillmentTask::class);

        $tasks = FulfillmentTask::query()
            ->forAssignedContractor($request->user())
            ->with([
                'tenant:id,name,custom_values',
                'tenant.assets:id,tenant_id,type,label,external_url',
                'campaignPack:id,meta_ad_copy,google_ad_copy,creative_brief',
            ])
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Contractor/Tasks/Index', [
            'tasks' => ContractorTaskResource::collection($tasks)->resolve(),
            'statuses' => collect(FulfillmentTaskStatus::cases())->map(fn (FulfillmentTaskStatus $s): array => [
                'value' => $s->value,
                'label' => $s->label(),
            ])->all(),
        ]);
    }

    public function update(Request $request, int $task): RedirectResponse
    {
        $task = FulfillmentTask::query()
            ->withoutGlobalScope(TenantScope::class)
            ->findOrFail($task);

        Gate::authorize('update', $task);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::enum(FulfillmentTaskStatus::class)],
            'deliverable_url' => ['nullable', 'url', 'max:500'],
            'contractor_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $newStatus = FulfillmentTaskStatus::from($validated['status']);
        $task->status = $newStatus;
        $task->deliverable_url = $validated['deliverable_url'] ?? $task->deliverable_url;
        $task->contractor_notes = $validated['contractor_notes'] ?? $task->contractor_notes;
        $task->completed_at = $newStatus === FulfillmentTaskStatus::Done ? now() : null;
        $task->save();

        return redirect()
            ->route('contractor.tasks.index')
            ->with('success', 'Taak bijgewerkt.');
    }
}
