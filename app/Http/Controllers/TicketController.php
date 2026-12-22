<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Jobs\LogTicketCreated;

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

        $ticket = Ticket::create($validated);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Demande créée avec succès.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('activities');

        return view('tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,resolved',
        ]);

        if ($ticket->status !== $validated['status']) {

            $oldStatus = $ticket->status;

            $ticket->update($validated);

            $ticket->activities()->create([
                'message' => "Statut modifié de {$oldStatus} vers {$validated['status']}.",
            ]);
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Statut modifié avec succès.');
    }
}