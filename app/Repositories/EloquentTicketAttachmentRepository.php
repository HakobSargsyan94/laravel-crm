<?php

namespace App\Repositories;

use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Repositories\Contracts\TicketAttachmentRepositoryInterface;

class EloquentTicketAttachmentRepository implements TicketAttachmentRepositoryInterface
{
    public function createMany(Ticket $ticket, array $attachments): array
    {
        $created = [];

        foreach ($attachments as $attachment) {
            $created[] = $ticket->attachments()->create($attachment);
        }

        return $created;
    }
}
