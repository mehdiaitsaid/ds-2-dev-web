<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class LogTicketCreated implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $ticketId) {}

    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);
        if (! $ticket) {
            return;
        }

        TicketActivity::create([
            'ticket_id'  => $ticket->id,
            'message'    => 'La demande a été créée automatiquement.',
            'created_at' => now(),
        ]);
    }
}
