<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FulfillmentTaskStatus;
use App\Enums\FulfillmentTaskType;
use App\Models\Concerns\BelongsToTenant;
use App\Models\Scopes\TenantScope;
use App\Policies\FulfillmentTaskPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents a single onboarding or creative production task assigned to Super Admin or a Contractor.
 */
#[Fillable([
    'tenant_campaign_pack_id',
    'assigned_to_user_id',
    'task_type',
    'title',
    'instructions',
    'checklist_state',
    'status',
    'sort_order',
    'deliverable_url',
    'contractor_notes',
    'due_at',
    'completed_at',
])]
#[UsePolicy(FulfillmentTaskPolicy::class)]
class FulfillmentTask extends Model
{
    use BelongsToTenant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'task_type' => FulfillmentTaskType::class,
            'status' => FulfillmentTaskStatus::class,
            'checklist_state' => 'array',
            'sort_order' => 'integer',
            'due_at' => 'immutable_datetime',
            'completed_at' => 'immutable_datetime',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function campaignPack(): BelongsTo
    {
        return $this->belongsTo(TenantCampaignPack::class, 'tenant_campaign_pack_id');
    }

    /**
     * Safely query tasks assigned to a specific contractor without relying on tenant_id session scope.
     */
    #[Scope]
    protected function forAssignedContractor(Builder $query, User $user): void
    {
        $query->withoutGlobalScope(TenantScope::class)
            ->where('assigned_to_user_id', $user->id);
    }
}
