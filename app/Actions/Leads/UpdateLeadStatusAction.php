<?php

declare(strict_types=1);

namespace App\Actions\Leads;

use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Updates lead status/ROI value while enforcing Belgian GBA/AVG retention periods and logging history.
 */
class UpdateLeadStatusAction
{
    /**
     * Transition lead status, recalculate GDPR expiration, and record a StatusChanged activity when changed.
     */
    public function execute(
        Lead $lead,
        LeadStatus $newStatus,
        ?User $actor = null,
        ?int $estimatedValueCents = null,
    ): Lead {
        return DB::transaction(function () use ($lead, $newStatus, $actor, $estimatedValueCents): Lead {
            $oldStatus = $lead->status;
            $lead->status = $newStatus;

            if ($estimatedValueCents !== null) {
                $lead->estimated_value_cents = max(0, $estimatedValueCents);
            }

            // Rejected leads expire after 30 days unless the candidate opted into the 6-month talent pool.
            if ($newStatus === LeadStatus::Lost) {
                $lead->rejected_at = now();
                $lead->expires_at = $lead->gdpr_talent_pool_consent
                    ? now()->addMonths(6)
                    : now()->addDays(30);
            } else {
                $lead->rejected_at = null;
                $lead->expires_at = $lead->gdpr_talent_pool_consent
                    ? now()->addMonths(6)
                    : null;
            }

            $lead->save();

            if ($oldStatus !== $newStatus) {
                LeadActivity::create([
                    'lead_id' => $lead->id,
                    'user_id' => $actor?->id,
                    'type' => LeadActivityType::StatusChanged,
                    'content' => "Status gewijzigd van {$oldStatus->label()} naar {$newStatus->label()}.",
                ]);
            }

            return $lead;
        });
    }
}
