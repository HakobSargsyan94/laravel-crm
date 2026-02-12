<?php

namespace App\Repositories\Contracts;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

interface TicketRepositoryInterface
{
    public function create(array $data): Ticket;

    public function update(Ticket $ticket, array $data): Ticket;

    public function findById(int $id): ?Ticket;

    public function queryWithRelations(): Builder;

    public function paginateFiltered(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function countCreatedToday(): int;

    public function countCreatedThisWeek(): int;

    public function countCreatedThisMonth(): int;

    public function existsForDay(string $email, string $phone, Carbon $start, Carbon $end): bool;
}
