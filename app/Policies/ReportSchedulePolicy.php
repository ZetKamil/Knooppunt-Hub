<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ReportSchedule;
use App\Models\User;

/**
 * Enforces tenant isolation on automated report schedule settings.
 */
class ReportSchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || ($user->isClient() && $user->tenant_id !== null);
    }

    public function view(User $user, ReportSchedule $schedule): bool
    {
        return $user->isSuperAdmin() || $user->tenant_id === $schedule->tenant_id;
    }

    public function update(User $user, ReportSchedule $schedule): bool
    {
        return $user->isSuperAdmin() || $user->tenant_id === $schedule->tenant_id;
    }
}
