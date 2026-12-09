<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Stores client media assets (raw photos, logos, Drive links) shared with fulfillment contractors.
 */
#[Fillable([
    'uploaded_by_user_id',
    'type',
    'label',
    'storage_path',
    'external_url',
    'is_approved_for_ads',
])]
class TenantAsset extends Model
{
    use BelongsToTenant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_approved_for_ads' => 'boolean',
        ];
    }
}
