<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        $priorities = Ticket::PRIORITIES;

        return view('tickets.create', compact('priorities'));
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $ticket = Ticket::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => 'new',
        ]);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Demande créée. La journalisation automatique a été placée en file d\'attente.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load([
            'activities' => fn ($query) => $query->latest('created_at')->latest('id'),
        ]);

        $statuses = Ticket::STATUSES;

        return view('tickets.show', compact('ticket', 'statuses'));
    }

    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Ticket::STATUSES))],
        ], [
            'status.required' => 'Veuillez sélectionner un statut.',
            'status.in' => 'Le statut sélectionné est invalide.',
        ]);

        $ticket->update([
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Statut mis à jour avec succès.');
    }
}