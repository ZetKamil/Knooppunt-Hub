<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProspectStatus;
use Database\Factories\ProspectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'niche_blueprint_id',
    'converted_tenant_id',
    'pitch_token',
    'pitch_config',
    'pitch_expires_at',
    'google_place_id',
    'source',
    'company_name',
    'industry',
    'city',
    'owner_name',
    'phone',
    'email',
    'website_url',
    'vdab_vacancy_url',
    'status',
    'ai_audit_summary',
    'last_contacted_at',
    'next_follow_up_at',
    'notes',
])]
class Prospect extends Model
{
    /** @use HasFactory<ProspectFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ProspectStatus::class,
            'pitch_config' => 'array',
            'pitch_expires_at' => 'immutable_datetime',
            'last_contacted_at' => 'immutable_datetime',
            'next_follow_up_at' => 'immutable_datetime',
        ];
    }

    public function nicheBlueprint(): BelongsTo
    {
        return $this->belongsTo(NicheBlueprint::class);
    }

    public function convertedTenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'converted_tenant_id');
    }
}
