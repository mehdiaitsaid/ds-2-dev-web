<?php

namespace App\Http\Controllers;

use App\Jobs\LogTicketActivity;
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

        $ticket = Ticket::create($validated);

        LogTicketActivity::dispatch(
            $ticket,
            'Ticket created'
        );

        return redirect()->route('tickets.index');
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

        LogTicketActivity::dispatch(
            $ticket,
            'Status changed to '.$ticket->status
        );

        return redirect()->route('tickets.show', $ticket);
    }
}
