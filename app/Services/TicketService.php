<?php

namespace App\Services;

use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use App\Models\TicketActivity;
use App\Models\User;

class TicketService
{
    public function createTicket(array $data): Ticket
    {
        $user = User::firstOrFail();

        $ticket = Ticket::create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => 'Nouveau',
        ]);

        LogTicketCreated::dispatch($ticket);

        return $ticket;
    }

    public function updateStatus(Ticket $ticket, string $status): void
    {
        $oldStatus = $ticket->status;

        $ticket->update([
            'status' => $status,
        ]);

        TicketActivity::create([
            'ticket_id' => $ticket->id,
            'user_id' => $ticket->user_id,
            'action' => 'status_updated',
            'description' => "Statut changé de {$oldStatus} à {$status}.",
        ]);
    }
}