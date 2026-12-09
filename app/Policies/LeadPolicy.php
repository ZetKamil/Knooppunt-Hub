<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

/**
 * Enforces defense-in-depth authorization for tenant lead access and mutations.
 */
class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || ($user->isClient() && $user->tenant_id !== null);
    }

    public function view(User $user, Lead $lead): bool
    {
        return $user->isSuperAdmin() || $user->tenant_id === $lead->tenant_id;
    }

    public function update(User $user, Lead $lead): bool
    {
        return $user->isSuperAdmin() || $user->tenant_id === $lead->tenant_id;
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->isSuperAdmin();
    }
}
