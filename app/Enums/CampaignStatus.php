<?php

declare(strict_types=1);

namespace App\Enums;

enum CampaignStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Paused = 'paused';
    case Closed = 'closed';

    /**
     * Get the human-readable Dutch label for the campaign status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Concept',
            self::Active => 'Actief',
            self::Paused => 'Gepauzeerd',
            self::Closed => 'Gesloten',
        };
    }
}
