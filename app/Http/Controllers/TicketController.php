<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Jobs\LogTicketCreated;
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
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,normal,high',
        ]);

        $ticket = Ticket::create($data);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('tickets.show', $ticket);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('activities');

        return view('tickets.show', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'status' => 'required|in:new,in_progress,resolved',
        ]);

        $ticket->update($data);

        return redirect()->route('tickets.show', $ticket);
    }
}