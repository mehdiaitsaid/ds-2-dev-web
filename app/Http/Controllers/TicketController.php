<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use App\Models\TicketActivity;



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
            'priority' => 'required|in:low,medium,high',
        ]);

        $ticket = Ticket::create($validated);

        LogTicketCreated::dispatch($ticket);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket created successfully!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('activities');

        return view('tickets.show', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,resolved',
        ]);

        $ticket->update($validated);

        TicketActivity::create([
            'ticket_id' => $ticket->id,
            'activity' => 'Status changed to ' . $validated['status'],
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Status updated successfully!');
    }
}
