<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketCreated implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly int $ticketId) {}

    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);

        if (! $ticket) {
            return;
        }

        TicketActivity::create([
            'ticket_id' => $ticket->id,
            'message' => 'La demande a été créée automatiquement.',
            'created_at' => now(),
        ]);
    }
}