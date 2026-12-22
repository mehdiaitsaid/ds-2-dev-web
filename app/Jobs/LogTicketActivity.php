<?php

namespace App\Jobs;

use App\Models\TicketHistory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketActivity implements ShouldQueue
{
    use Queueable;

    public $ticketId;
    public $action;
    public $details;

    public function __construct($ticketId, $action, $details = null)
    {
        $this->ticketId = $ticketId;
        $this->action = $action;
        $this->details = $details;
    }

    public function handle(): void
    {
        TicketHistory::create([
            'ticket_id' => $this->ticketId,
            'action' => $this->action,
            'details' => $this->details,
        ]);
    }
}
