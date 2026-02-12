<?php

namespace App\Enums;

enum TicketStatus: string
{
    case NewTicket = 'new';
    case InProgress = 'in_progress';
    case Processed = 'processed';

    public function label(): string
    {
        return match ($this) {
            self::NewTicket => 'New',
            self::InProgress => 'In Progress',
            self::Processed => 'Processed',
        };
    }
}
