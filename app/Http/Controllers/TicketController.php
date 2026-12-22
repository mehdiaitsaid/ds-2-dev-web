<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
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
        return view('tickets.create');
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = Ticket::create([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'priority' => $request->validated('priority'),
            'status' => 'new',
        ]);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'La demande a été enregistrée.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load([
            'activities' => fn ($query) => $query->orderByDesc('created_at')->orderByDesc('id'),
        ]);

        return view('tickets.show', compact('ticket'));
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $ticket->update([
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Le statut a été mis à jour.');
    }
}