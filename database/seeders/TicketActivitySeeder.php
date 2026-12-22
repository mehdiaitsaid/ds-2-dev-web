<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Database\Seeder;

class TicketActivitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Ticket::all() as $ticket) {
            TicketActivity::factory()->count(2)->create([
                'ticket_id' => $ticket->id,
                'user_id' => $ticket->user_id,
            ]);
        }
    }
}