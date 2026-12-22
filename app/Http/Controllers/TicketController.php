<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Display all tickets
    public function index()
    {
        $tickets = Ticket::with('activities')
            ->latest()
            ->get();

       

    return view('tickets.index', compact('tickets'));
    }

    // Show create ticket form
    public function create()
    {
        return view('tickets.create');
    }

    // Store a new ticket
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'priority' => 'required|in:low,normal,high',
    ]);

    $ticket = Ticket::create($validated);

    $ticket->activities()->create([
        'message' => 'Ticket created.',
    ]);

    return redirect()
        ->route('tickets.index')
        ->with('success', 'Ticket created successfully.');
}

    // Display one ticket
   public function show(Ticket $ticket)
{
    $ticket->load('activities');

    return view('tickets.show', compact('ticket'));
}

    // Show edit ticket form
   public function edit(Ticket $ticket)
{
    return view('tickets.edit', compact('ticket'));
}

    // Update a ticket
    public function update(Request $request, Ticket $ticket)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'priority' => 'required|in:low,normal,high',
        'status' => 'required|in:new,in_progress,resolved',
    ]);

    $ticket->update($validated);

    $ticket->activities()->create([
        'message' => 'Ticket updated. New status: ' . $ticket->status,
    ]);

    return redirect()
        ->route('tickets.show', $ticket->id)
        ->with('success', 'Ticket updated successfully.');
}

    public function destroy(Ticket $ticket)
{
    $ticket->delete();

    return redirect()
        ->route('tickets.index')
        ->with('success', 'Ticket deleted successfully.');
}
}
