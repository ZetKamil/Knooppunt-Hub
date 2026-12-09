<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;

/**
 * Restricts campaign visibility to owning tenants and campaign management to Super Admins.
 */
class CampaignPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || ($user->isClient() && $user->tenant_id !== null);
    }

    public function view(User $user, Campaign $campaign): bool
    {
        return $user->isSuperAdmin() || $user->tenant_id === $campaign->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, Campaign $campaign): bool
    {
        return $user->isSuperAdmin();
    }
}
