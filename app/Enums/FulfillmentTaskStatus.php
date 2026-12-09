<?php

declare(strict_types=1);

namespace App\Enums;

enum FulfillmentTaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case InReview = 'in_review';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'Te doen',
            self::InProgress => 'Bezig',
            self::InReview => 'Ter controle',
            self::Done => 'Afgerond',
        };
    }
}
