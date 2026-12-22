<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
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

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
        ]);

        LogTicketCreated::dispatch($ticket->id);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('activities');

        return view('tickets.show', compact('ticket'));
    }

    public function update(Ticket $ticket): RedirectResponse
    {
        $validated = request()->validate([
            'status' => ['required', 'in:new,in_progress,resolved'],
        ]);

        $ticket->update($validated);

        return back()->with('success', 'Ticket status updated successfully.');
    }
}

