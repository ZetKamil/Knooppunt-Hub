<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Fulfillment\ApplyBlueprintToTenantAction;
use App\Enums\FulfillmentTaskStatus;
use App\Http\Controllers\Controller;
use App\Models\FulfillmentTask;
use App\Models\NicheBlueprint;
use App\Models\Tenant;
use App\Models\TenantAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Handles Super Admin fulfillment cockpit actions: applying blueprints, managing assets, and assigning tasks.
 */
class TenantFulfillmentController extends Controller
{
    public function applyBlueprint(
        Request $request,
        Tenant $tenant,
        ApplyBlueprintToTenantAction $action,
    ): RedirectResponse {
        $validated = $request->validate([
            'niche_blueprint_id' => ['required', 'integer', 'exists:niche_blueprints,id'],
            'city' => ['required', 'string', 'max:120'],
            'radius_km' => ['nullable', 'integer', 'min:10', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:120'],
        ]);

        $blueprint = NicheBlueprint::query()->findOrFail($validated['niche_blueprint_id']);

        $action->execute($tenant, $blueprint, array_filter([
            'company_name' => $tenant->name,
            'city' => $validated['city'],
            'radius_km' => isset($validated['radius_km']) ? (string) $validated['radius_km'] : null,
            'job_title' => $validated['job_title'] ?? null,
        ], fn ($v): bool => $v !== null));

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', "Blueprint \"{$blueprint->name}\" sklonowany: /w/{$tenant->slug}, pakiet reklam i 5 zadań gotowe!");
    }

    public function storeAsset(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(['logo', 'photo_raw', 'video_raw', 'ad_creative', 'drive_link'])],
            'label' => ['required', 'string', 'max:255'],
            'external_url' => ['required', 'url', 'max:500'],
        ]);

        $asset = new TenantAsset;
        $asset->tenant_id = $tenant->id;
        $asset->fill([
            'uploaded_by_user_id' => $request->user()->id,
            'type' => $validated['type'],
            'label' => $validated['label'],
            'external_url' => $validated['external_url'],
            'is_approved_for_ads' => true,
        ]);
        $asset->save();

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', 'Zasób dodany dla wykonawców.');
    }

    public function updateTask(Request $request, Tenant $tenant, FulfillmentTask $task): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_to_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['required', 'string', Rule::enum(FulfillmentTaskStatus::class)],
        ]);

        $task->assigned_to_user_id = $validated['assigned_to_user_id'] ?? null;
        $task->status = FulfillmentTaskStatus::from($validated['status']);
        $task->completed_at = $task->status === FulfillmentTaskStatus::Done ? now() : null;
        $task->save();

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', 'Zadanie zaktualizowane.');
    }
}
