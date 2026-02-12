<?php

namespace Database\Factories;

use App\Enums\TicketStatus;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'subject' => fake()->sentence(6),
            'body' => fake()->paragraph(3),
            'status' => fake()->randomElement(array_map(
                static fn (TicketStatus $status) => $status->value,
                TicketStatus::cases()
            )),
            'manager_response_at' => null,
        ];
    }
}
