<?php

namespace App\Http\Controllers;

use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // list des dmnd
    public function index()
    {
        $tickets = Ticket::latest()->get();
        return view('demandes', compact('tickets'));
    }

    // CREAT formulaire
    public function create()
    {
        return view('create');
    }

    // enregister dmnd
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,normal,high',
        ]);

        $ticket = Ticket::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'new',
        ]);

        
        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('demandes')
            ->with('success', 'Demande créée avec succès.');
    }

    // DETAIl d'une dmnd
    public function show(Ticket $ticket)
    {
        $ticket->load(['activities' => fn($q) => $q->latest()]);
        return view('show', compact('ticket'));
    }

    // modifi statu de cmnd
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,resolved',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Statut mis à jour.');
    }
}