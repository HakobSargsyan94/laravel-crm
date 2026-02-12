<?php

namespace App\Services;

use App\Repositories\Contracts\TicketRepositoryInterface;

class TicketStatisticsService
{
    public function __construct(private readonly TicketRepositoryInterface $tickets)
    {
    }

    /**
     * @return array<string, int>
     */
    public function getStatistics(): array
    {
        return [
            'day' => $this->tickets->countCreatedToday(),
            'week' => $this->tickets->countCreatedThisWeek(),
            'month' => $this->tickets->countCreatedThisMonth(),
        ];
    }
}
