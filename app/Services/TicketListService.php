<?php

namespace App\Services;

use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TicketListService
{
    public function __construct(private readonly TicketRepositoryInterface $tickets)
    {
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->tickets->paginateFiltered($filters, $perPage);
    }
}
