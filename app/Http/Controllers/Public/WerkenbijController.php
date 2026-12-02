<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Actions\Leads\CreateLeadAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreWerkenbijLeadRequest;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Serves the public Zero-CV recruitment funnel (/w/{tenant:slug}) for each active tenant.
 */
class WerkenbijController extends Controller
{
    /**
     * Render the tenant-branded Zero-CV application page without exposing internal tenant fields.
     */
    public function show(Tenant $tenant): Response
    {
        abort_unless($tenant->is_active, 404);

        return Inertia::render('Public/Werkenbij', [
            'tenant' => [
                'name' => $tenant->name,
                'slug' => $tenant->slug,
                'logo_path' => $tenant->logo_path,
                'config' => $tenant->werkenbij_config ?? [],
            ],
        ]);
    }

    /**
     * Validate and store a public candidate application using the shared CreateLeadAction pipeline.
     */
    public function store(
        StoreWerkenbijLeadRequest $request,
        Tenant $tenant,
        CreateLeadAction $action,
    ): RedirectResponse {
        abort_unless($tenant->is_active, 404);

        $savingCents = (int) ($tenant->werkenbij_config['interim_saving_cents'] ?? 0);

        $action->execute($tenant, $request->toDto($savingCents));

        return back()->with('submitted', true);
    }
}
