<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketCreated implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Ticket $ticket
    ) {}

    public function handle(): void
    {
        TicketActivity::create([
            'ticket_id' => $this->ticket->id,
            'user_id' => $this->ticket->user_id,
            'action' => 'created',
            'description' => 'Ticket created successfully.',
        ]);
    }
}