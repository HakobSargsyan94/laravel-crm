<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminTicketIndexRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Repositories\Contracts\TicketRepositoryInterface;
use App\Services\TicketListService;
use App\Services\TicketService;
use App\Enums\TicketStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(AdminTicketIndexRequest $request, TicketListService $service): View
    {
        $filters = $request->validated();

        return view('admin.tickets.index', [
            'tickets' => $service->paginate($filters),
            'filters' => $filters,
            'statuses' => TicketStatus::cases(),
        ]);
    }

    public function show(int $ticketId, TicketRepositoryInterface $tickets): View
    {
        $ticket = $tickets->findById($ticketId);

        abort_unless($ticket, 404);

        return view('admin.tickets.show', [
            'ticket' => $ticket,
            'statuses' => TicketStatus::cases(),
        ]);
    }

    public function updateStatus(
        UpdateTicketStatusRequest $request,
        Ticket $ticket,
        TicketService $service
    ): RedirectResponse {
        $status = TicketStatus::from($request->validated('status'));
        $service->updateStatus($ticket, $status);

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('status', 'Ticket status updated.');
    }
}
