<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Scopes queries and automatically assigns tenant_id for tenant-owned models.
 */
trait BelongsToTenant
{
    /**
     * Register TenantScope and assign tenant_id on creation for authenticated client users.
     */
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function (Model $model): void {
            if ($model->getAttribute('tenant_id') !== null) {
                return;
            }

            // Skip scoping/assignment in stateless contexts (queues, cron, API, public funnels).
            if (! auth()->hasUser()) {
                return;
            }

            $user = auth()->user();

            if (! $user->isSuperAdmin() && $user->tenant_id !== null) {
                $model->setAttribute('tenant_id', $user->tenant_id);
            }
        });
    }

    /**
     * Get the tenant that owns this model.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Explicitly scope a query to a specific tenant without relying on session auth.
     */
    #[Scope]
    protected function forTenant(Builder $query, Tenant|int $tenant): void
    {
        $tenantId = $tenant instanceof Tenant ? $tenant->id : $tenant;

        $query->withoutGlobalScope(TenantScope::class)
            ->where($this->qualifyColumn('tenant_id'), $tenantId);
    }
}
