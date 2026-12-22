<?php

namespace App\Jobs;

use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

// ShouldQueue = le Job n'est pas exécuté tout de suite :
// il est enregistré dans la table "jobs" et exécuté plus tard par un worker (php artisan queue:work).
class LogTicketCreated implements ShouldQueue
{
    use Queueable;

    // Le Job reçoit seulement l'identifiant de la demande
    public function __construct(public int $ticketId)
    {
    }

    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);

        // La demande a pu être supprimée entre-temps
        if (! $ticket) {
            return;
        }

        $ticket->activities()->create([
            'message' => 'La demande a été créée automatiquement.',
        ]);
    }
}
