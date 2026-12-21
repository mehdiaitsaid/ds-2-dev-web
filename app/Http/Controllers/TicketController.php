<?php

namespace App\Http\Controllers;

use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:5'],
            'priority' => ['required', 'in:low,normal,high'],
        ]);

        $ticket = Ticket::create($validated + ['status' => 'new']);

        // L'historique est ajouté par le Job, jamais directement ici.
        LogTicketCreated::dispatch($ticket->id);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Demande créée. Son événement sera ajouté par le worker.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load(['activities' => fn ($query) => $query->latest('created_at')]);
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket): View
    {
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved'],
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Statut modifié avec succès.');
    }
}
