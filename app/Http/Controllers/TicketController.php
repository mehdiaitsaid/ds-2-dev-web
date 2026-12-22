<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;

class TicketController extends Controller
{
    // GET /tickets : liste des demandes
    public function index()
    {
        $tickets = Ticket::latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    // GET /tickets/create : formulaire de création
    public function create()
    {
        return view('tickets.create');
    }

    // POST /tickets : enregistrement + envoi du Job dans la file d'attente
    public function store(StoreTicketRequest $request)
    {
        $ticket = Ticket::create($request->validated());

        // On n'écrit PAS l'activité ici : on envoie le Job dans la queue (driver database)
        LogTicketCreated::dispatch($ticket->id);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'La demande a été créée.');
    }

    // GET /tickets/{ticket} : détail + historique
    public function show(Ticket $ticket)
    {
        $activities = $ticket->activities()->latest()->get();

        return view('tickets.show', compact('ticket', 'activities'));
    }

    // PATCH /tickets/{ticket}/status : modification du statut
    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket)
    {
        $ticket->update($request->validated());

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Le statut a été mis à jour.');
    }
}
