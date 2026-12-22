<?php

namespace App\Jobs;

use App\Models\TicketActivity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketCreated implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $ticketId,
        public ?int $userId = null,
        public ?string $status = 'open',
        public ?string $priority = null,
    ) {
    }

    public function handle(): void
    {
        TicketActivity::create([
            'ticket_id' => $this->ticketId,
            'user_id' => $this->userId,
            'type' => 'created',
            'body' => 'La demande a été créée automatiquement.',
            'meta' => [
                'status' => $this->status,
                'priority' => $this->priority,
            ],
        ]);
    }
}
