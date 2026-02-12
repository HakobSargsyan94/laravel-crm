<?php

namespace App\Repositories\Contracts;

use App\Models\Ticket;
use App\Models\TicketAttachment;

interface TicketAttachmentRepositoryInterface
{
    /**
     * @param array<int, array<string, mixed>> $attachments
     * @return array<int, TicketAttachment>
     */
    public function createMany(Ticket $ticket, array $attachments): array;
}
