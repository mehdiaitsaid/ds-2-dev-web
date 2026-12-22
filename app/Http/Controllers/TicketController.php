<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Jobs\LogTicketActivity;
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
            'priority' => 'required|in:low,medium,high',
        ]);

        $ticket = Ticket::create($validated);

        LogTicketActivity::dispatch(
            $ticket->id,
            'created',
            'Ticket created successfully'
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket created successfully!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('histories');

        return view('tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $oldStatus = $ticket->status;

        $ticket->update($validated);

        LogTicketActivity::dispatch(
            $ticket->id,
            'status_changed',
            "Status changed from {$oldStatus} to {$ticket->status}"
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket status updated!');
    }
}
