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

    public function label(): string
    {
        return match ($this) {
            self::New => 'Niuew',
            self::Contacted => 'Gecontacteerd',
            self::Qualified => 'Qualified',
            self::Won => 'Gewonnen',
            self::Lost => 'Verloren',
        };
    }
}