<?php

namespace App\Jobs;

use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketCreated implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $ticketId) {}

    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);

        // La demande a pu être supprimée avant le passage du worker.
        if (! $ticket) {
            return;
        }

        $ticket->activities()->create([
            'message' => 'La demande a été créée automatiquement.',
        ]);
    }
}
