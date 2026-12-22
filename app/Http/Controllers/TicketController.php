<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ticket::query()->with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        $tickets = $query->paginate(10)->withQueryString();

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
        ]);

        $ticket = Ticket::create([
            'user_id' => $request->user()?->id,
            'reference' => 'TCK-' . strtoupper(Str::random(8)),
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'status' => 'open',
            'priority' => $validated['priority'],
        ]);

        TicketActivity::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()?->id,
            'type' => 'created',
            'body' => 'Ticket créé.',
            'meta' => [
                'status' => $ticket->status,
                'priority' => $ticket->priority,
            ],
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Ticket créé avec succès.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load(['user', 'activities.user']);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket): View
    {
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
        ]);

        $oldStatus = $ticket->status;
        $oldPriority = $ticket->priority;

        $resolvedAt = $ticket->resolved_at;
        if (in_array($validated['status'], ['resolved', 'closed'], true) && ! $resolvedAt) {
            $resolvedAt = now();
        } elseif (! in_array($validated['status'], ['resolved', 'closed'], true)) {
            $resolvedAt = null;
        }

        $ticket->update([
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'resolved_at' => $resolvedAt,
        ]);

        if ($oldStatus !== $ticket->status) {
            TicketActivity::create([
                'ticket_id' => $ticket->id,
                'user_id' => $request->user()?->id,
                'type' => 'status_changed',
                'body' => "Statut changé de {$oldStatus} vers {$ticket->status}.",
                'meta' => ['from' => $oldStatus, 'to' => $ticket->status],
            ]);
        }

        if ($oldPriority !== $ticket->priority) {
            TicketActivity::create([
                'ticket_id' => $ticket->id,
                'user_id' => $request->user()?->id,
                'type' => 'priority_changed',
                'body' => "Priorité changée de {$oldPriority} vers {$ticket->priority}.",
                'meta' => ['from' => $oldPriority, 'to' => $ticket->priority],
            ]);
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Ticket mis à jour.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket supprimé.');
    }
}
