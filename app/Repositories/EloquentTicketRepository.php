<?php

namespace App\Repositories;

use App\Models\Ticket;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EloquentTicketRepository implements TicketRepositoryInterface
{
    public function create(array $data): Ticket
    {
        return Ticket::query()->create($data);
    }

    public function update(Ticket $ticket, array $data): Ticket
    {
        $ticket->fill($data);
        $ticket->save();

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        return $this->queryWithRelations()->find($id);
    }

    public function queryWithRelations(): Builder
    {
        return Ticket::query()->with(['customer', 'attachments']);
    }

    public function paginateFiltered(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->queryWithRelations();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['email'])) {
            $query->whereHas('customer', function (Builder $customerQuery) use ($filters) {
                $customerQuery->where('email', 'like', '%' . $filters['email'] . '%');
            });
        }

        if (!empty($filters['phone'])) {
            $query->whereHas('customer', function (Builder $customerQuery) use ($filters) {
                $customerQuery->where('phone', 'like', '%' . $filters['phone'] . '%');
            });
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();
    }

    public function countCreatedToday(): int
    {
        return Ticket::query()->createdToday()->count();
    }

    public function countCreatedThisWeek(): int
    {
        return Ticket::query()->createdThisWeek()->count();
    }

    public function countCreatedThisMonth(): int
    {
        return Ticket::query()->createdThisMonth()->count();
    }

    public function existsForDay(string $email, string $phone, Carbon $start, Carbon $end): bool
    {
        return Ticket::query()
            ->whereBetween('created_at', [$start, $end])
            ->whereHas('customer', function (Builder $query) use ($email, $phone) {
                $query->where('email', $email)->orWhere('phone', $phone);
            })
            ->exists();
    }
}
