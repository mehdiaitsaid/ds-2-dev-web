<?php

namespace App\Http\Controllers;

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

        // Envoi du Job dans la file d'attente (pas d'écriture directe)
        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Demande créée avec succès ! Le traitement de l\'historique est en file d\'attente.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['activities' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);
        return view('tickets.show', compact('ticket'));
    }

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