<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global Eloquent scope enforcing row-level tenant isolation for authenticated client sessions.
 */
class TenantScope implements Scope
{
    /**
     * Apply tenant filtering only when a non-SuperAdmin user is authenticated.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Guard against null auth()->user() in queues, cron jobs, API keys, and public funnels.
        if (! auth()->hasUser()) {
            return;
        }

        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return;
            if ($user->isContractor()) {
                // Contractors must never read tenant-scoped client data via TenantScope.
                $builder->whereRaw('1 = 0');

                return;
            }
        }

        $builder->where($model->qualifyColumn('tenant_id'), $user->tenant_id);
    }
}
