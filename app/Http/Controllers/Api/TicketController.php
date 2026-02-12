<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Services\TicketService;
use Symfony\Component\HttpFoundation\Response;

class TicketController extends Controller
{
    public function store(StoreTicketRequest $request, TicketService $service): Response
    {
        $ticket = $service->createTicket(
            $request->validated(),
            $request->file('attachments', [])
        );

        return (new TicketResource($ticket))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
