<?php

namespace Tests\Feature\Api;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_ticket_statistics(): void
    {
        Carbon::setTestNow(Carbon::parse('2025-01-15 10:00:00'));

        Ticket::factory()->create(['created_at' => now(), 'updated_at' => now()]);
        Ticket::factory()->create(['created_at' => now()->subDay(), 'updated_at' => now()->subDay()]);
        Ticket::factory()->create(['created_at' => now()->subDays(10), 'updated_at' => now()->subDays(10)]);
        Ticket::factory()->create(['created_at' => now()->subMonths(2), 'updated_at' => now()->subMonths(2)]);

        $response = $this->getJson('/api/tickets/statistics');

        $response->assertOk();
        $response->assertJson([
            'day' => 1,
            'week' => 2,
            'month' => 3,
        ]);

        Carbon::setTestNow();
    }
}
