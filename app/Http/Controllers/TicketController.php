<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::latest()->paginate(15);

        return view('tickets.index', [
            'tickets' => $tickets,
            'statuses' => Ticket::STATUSES,
            'priorities' => Ticket::PRIORITIES,
        ]);
    }

    public function create(): View
    {
        return view('tickets.create', [
            'priorities' => Ticket::PRIORITIES,
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = Ticket::create([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'priority' => $request->validated('priority'),
            'status' => 'new',
        ]);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Demande créée. L’enregistrement de l’historique est en cours de traitement.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('activities');

        return view('tickets.show', [
            'ticket' => $ticket,
            'statuses' => Ticket::STATUSES,
        ]);
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $ticket->update([
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Le statut de la demande a été mis à jour.');
    }
}