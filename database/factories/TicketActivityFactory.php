<?php

namespace Database\Factories;
use App\Models\ticket_Activity;
use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketActivity>
 */
class TicketActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tecket_id' => Ticket::factory(),
            'ticket_id' => \App\Models\Ticket::factory(),
        'message' => fake()->sentence(),
        ];
    }
}
