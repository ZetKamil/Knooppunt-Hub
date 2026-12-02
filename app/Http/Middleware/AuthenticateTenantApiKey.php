<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateTenantApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $rawKey = $request->header('X-API-Key');

        if (! is_string($rawKey) || strlen($rawKey) < 12) {
            return response()->json(['message' => 'Missing or invalid API key.'], 401);
        }

        $prefix = substr($rawKey, 0, 12);
        $tenant = Tenant::where('api_key_prefix', $prefix)->first();

        if (! $tenant || ! hash_equals($tenant->api_key_hash, hash('sha256', $rawKey))) {
            return response()->json(['message' => 'Invalid API key.'], 401);
        }

        if (! $tenant->is_active) {
            return response()->json(['message' => 'Tenant account is inactive.'], 403);
        }

        $request->attributes->set('tenant', $tenant);
        Context::add('tenant_id', $tenant->id);

        return $next($request);
    }
}
