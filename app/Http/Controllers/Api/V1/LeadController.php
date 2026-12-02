<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Leads\CreateLeadAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreLeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;

/**
 * Handles external website lead submissions authenticated via X-API-Key.
 */
class LeadController extends Controller
{
    /**
     * Persist a validated website lead for the authenticated tenant and return 201 Created.
     */
    public function store(StoreLeadRequest $request, CreateLeadAction $action): JsonResponse
    {
        /** @var Tenant $tenant */
        $tenant = $request->attributes->get('tenant');

        $lead = $action->execute($tenant, $request->toDto());

        return (new LeadResource($lead))
            ->response()
            ->setStatusCode(201);
    }
}
