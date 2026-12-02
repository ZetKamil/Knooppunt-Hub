<?php

declare(strict_types=1);

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Qualified = 'qualified';
    case Won = 'won';
    case Lost = 'lost';

    /**
     * Get the human-readable Dutch label for the lead status.
     */
    public function label(): string
    {
        return match ($this) {
            self::New => 'Nieuw',
            self::Contacted => 'Gecontacteerd',
            self::Qualified => 'Afspraak',
            self::Won => 'Gewonnen',
            self::Lost => 'Verloren',
        };
    }
}
