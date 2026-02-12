<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::query()->get();

        if ($customers->isEmpty()) {
            $customers = Customer::factory()->count(5)->create();
        }

        Ticket::factory()
            ->count(12)
            ->state(fn () => ['customer_id' => $customers->random()->id])
            ->create();
    }
}
