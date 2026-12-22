<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

class LogTicketCreated implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public function __construct(public int $ticketId)
    {
    }

    public function handle(): void
    {
        if (! Ticket::whereKey($this->ticketId)->exists()) {
            return;
        }

        TicketActivity::create([
            'ticket_id' => $this->ticketId,
            'message' => 'La demande a été créée automatiquement.',
        ]);
    }
}