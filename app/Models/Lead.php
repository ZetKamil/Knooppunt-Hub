<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LeadStatus;
use App\Models\Concerns\BelongsToTenant;
use App\Policies\LeadPolicy;
use Database\Factories\LeadFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'campaign_id',
    'source',
    'external_lead_id',
    'full_name',
    'phone',
    'email',
    'estimated_value_cents',
    'extra_data',
    'status',
    'gdpr_talent_pool_consent',
    'whatsapp_opt_in',
])]
#[UsePolicy(LeadPolicy::class)]

class Lead extends Model
{
    /** @use HasFactory<LeadFactory> */
    use BelongsToTenant, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estimated_value_cents' => 'integer',
            'extra_data' => 'array',
            'status' => LeadStatus::class,
            'gdpr_consented_at' => 'immutable_datetime',
            'gdpr_talent_pool_consent' => 'boolean',
            'whatsapp_opt_in' => 'boolean',
            'rejected_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class);
    }
}
