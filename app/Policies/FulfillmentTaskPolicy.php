<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FulfillmentTask;
use App\Models\User;

/**
 * Restricts fulfillment task access to Super Admins and the specifically assigned Contractor.
 */
class FulfillmentTaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isContractor();
    }

    public function view(User $user, FulfillmentTask $task): bool
    {
        return $user->isSuperAdmin() || ($user->isContractor() && $task->assigned_to_user_id === $user->id);
    }

    public function update(User $user, FulfillmentTask $task): bool
    {
        return $user->isSuperAdmin() || ($user->isContractor() && $task->assigned_to_user_id === $user->id);
    }
}
