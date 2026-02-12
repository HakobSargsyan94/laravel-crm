<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\TicketAttachmentRepositoryInterface;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class TicketService
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customers,
        private readonly TicketRepositoryInterface $tickets,
        private readonly TicketAttachmentRepositoryInterface $attachments
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<int, UploadedFile> $files
     */
    public function createTicket(array $payload, array $files = []): Ticket
    {
        $customer = $this->customers->findByContact($payload['email'], $payload['phone']);

        if ($customer) {
            $customer = $this->customers->update($customer, [
                'name' => $payload['name'],
                'email' => $payload['email'],
                'phone' => $payload['phone'],
            ]);
        } else {
            $customer = $this->customers->create([
                'name' => $payload['name'],
                'email' => $payload['email'],
                'phone' => $payload['phone'],
            ]);
        }

        $ticket = $this->tickets->create([
            'customer_id' => $customer->id,
            'subject' => $payload['subject'],
            'body' => $payload['body'],
            'status' => TicketStatus::NewTicket,
        ]);

        if ($files !== []) {
            $stored = $this->storeAttachments($ticket, $files);
            $this->attachments->createMany($ticket, $stored);
        }

        return $ticket->load(['customer', 'attachments']);
    }

    public function updateStatus(Ticket $ticket, TicketStatus $status): Ticket
    {
        $data = ['status' => $status];

        if ($ticket->manager_response_at === null && $status !== TicketStatus::NewTicket) {
            $data['manager_response_at'] = now();
        }

        return $this->tickets->update($ticket, $data);
    }

    /**
     * @param array<int, UploadedFile> $files
     * @return array<int, array<string, mixed>>
     */
    private function storeAttachments(Ticket $ticket, array $files): array
    {
        $stored = [];

        foreach ($files as $file) {
            $extension = $file->getClientOriginalExtension();
            $filename = Str::uuid()->toString() . ($extension !== '' ? '.' . $extension : '');
            $path = $file->storeAs("tickets/{$ticket->id}", $filename, 'public');

            $stored[] = [
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType() ?? 'application/octet-stream',
                'size' => $file->getSize(),
            ];
        }

        return $stored;
    }
}
