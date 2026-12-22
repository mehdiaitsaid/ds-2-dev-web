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
            'title'       => $request->title,
            'description' => $request->description,
            'priority'    => $request->priority,
            'status'      => 'new',
        ]);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('tickets.index')
                         ->with('success', 'Demande créée avec succès.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('activities');
        return view('tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,resolved',
        ]);

        $ticket->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour.');
    }
}
