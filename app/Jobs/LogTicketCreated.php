<?php

namespace App\Jobs;

use App\Models\TicketActivity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketCreated implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $ticketId
    ) {}

    public function handle(): void
    {
        TicketActivity::create([
            'ticket_id' => $this->ticketId,
            'message' => 'La demande a été créée automatiquement.',
            'created_at' => now(),
        ]);
    }
}
