<?php

declare(strict_types=1);

namespace App\Enums;

enum LeadActivityType: string
{
    case Note = 'note';
    case EmailSent = 'email_sent';
    case StatusChanged = 'status_changed';

    /**
     * Get the human-readable Dutch label for the activity type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Note => 'Notitie',
            self::EmailSent => 'E-mail verzonden',
            self::StatusChanged => 'Status gewijzigd',
        };
    }
}
