<?php

declare(strict_types=1);

namespace App\Enums;

enum ProspectStatus: string
{
    case New = 'new';
    case ToCall = 'to_call';
    case NoAnswer = 'no_answer';
    case Interested = 'interested';
    case Meeting = 'meeting';
    case Converted = 'converted';
    case Rejected = 'rejected';

    /**
     * Get the human-readable Dutch label for the prospect status.
     */
    public function label(): string
    {
        return match ($this) {
            self::New => 'Nieuw',
            self::ToCall => 'Opbellen',
            self::NoAnswer => 'Niet bereikt',
            self::Interested => 'Geïnteresseerd',
            self::Meeting => 'Afspraak',
            self::Converted => 'Geconverteerd',
            self::Rejected => 'Afgewezen',
        };
    }
}
