<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private TicketService $ticketService
    ) {}

    public function index(): View
    {
        $tickets = Ticket::with('user')->latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = $this->ticketService->createTicket(
            $request->validated()
        );

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Ticket créé avec succès.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load(['user', 'activities.user']);

        return view('tickets.show', compact('ticket'));
    }

    public function updateStatus(
        UpdateTicketStatusRequest $request,
        Ticket $ticket
    ): RedirectResponse {
        $this->ticketService->updateStatus(
            $ticket,
            $request->validated('status')
        );

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Statut mis à jour.');
    }
}