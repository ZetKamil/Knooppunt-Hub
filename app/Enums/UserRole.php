<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Client = 'client';
    case Contractor = 'contractor';

    /**
     * Get the human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Client => 'Klant',
            self::Contractor => 'Uitvoerder (Contractor)'
        };
    }
}
