<?php

namespace App\Services;

use App\Repositories\Contracts\TicketRepositoryInterface;
use Carbon\Carbon;

class TicketRateLimitService
{
    public function __construct(private readonly TicketRepositoryInterface $tickets)
    {
    }

    public function reachedLimit(string $email, string $phone): bool
    {
        $start = Carbon::now()->startOfDay();
        $end = Carbon::now()->endOfDay();

        return $this->tickets->existsForDay($email, $phone, $start, $end);
    }
}
