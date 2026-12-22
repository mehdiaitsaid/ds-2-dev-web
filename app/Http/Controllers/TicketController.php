<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = Ticket::create([
            ...$request->validated(),
            'status' => 'new',
        ]);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('tickets.show', $ticket)
            ->with('status', 'Demande créée ; historique en cours de traitement.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('activities');
        return view('tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved'],
        ]);

        $ticket->update(['status' => $data['status']]);

        return back()->with('status', 'Statut mis à jour.');
    }
}
