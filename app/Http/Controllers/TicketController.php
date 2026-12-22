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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,normal,high',
        ]);

        $ticket = Ticket::create($validated + ['status' => 'new']);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket created successfully.');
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

    $ticket->update($validated);

    return back()->with('success', 'Statut modifié.');
}
}
