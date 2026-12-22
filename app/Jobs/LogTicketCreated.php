<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketCreated implements ShouldQueue
{
    use Queueable;

    protected int $ticketId;

    public function __construct(int $ticketId)
    {
        $this->ticketId = $ticketId;
    }

    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);

        if (!$ticket) {
            return;
        }

        TicketActivity::create([
            'ticket_id' => $ticket->id,
            'message' => 'Demande créée automatiquement',
        ]);
    }
}
