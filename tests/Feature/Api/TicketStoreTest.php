<?php

namespace Tests\Feature\Api;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_ticket_with_attachments(): void
    {
        Storage::fake('public');

        $payload = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+15551234567',
            'subject' => 'Need help',
            'body' => 'Please call me back.',
            'attachments' => [
                UploadedFile::fake()->create('brief.pdf', 120),
            ],
        ];

        $response = $this->post('/api/tickets', $payload, ['Accept' => 'application/json']);

        $response->assertCreated();
        $this->assertDatabaseCount('tickets', 1);

        $ticket = Ticket::query()->firstOrFail();
        $this->assertSame(TicketStatus::NewTicket, $ticket->status);
        $this->assertCount(1, $ticket->attachments);

        Storage::disk('public')->assertExists($ticket->attachments->first()->path);
    }

    public function test_it_blocks_multiple_tickets_per_day_for_same_contact(): void
    {
        $payload = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '+15557654321',
            'subject' => 'Question',
            'body' => 'First ticket.',
        ];

        $this->post('/api/tickets', $payload, ['Accept' => 'application/json'])->assertCreated();

        $response = $this->post('/api/tickets', $payload, ['Accept' => 'application/json']);

        $response->assertStatus(422);
    }
}
