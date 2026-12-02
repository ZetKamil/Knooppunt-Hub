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

class WerkenbijController extends Controller
{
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
