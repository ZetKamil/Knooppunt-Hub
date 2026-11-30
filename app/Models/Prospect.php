<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProspectStatus;
use Database\Factories\ProspectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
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
            'last_contacted_at' => 'immutable_datetime',
            'next_follow_up_at' => 'immutable_datetime',
        ];
    }
}
