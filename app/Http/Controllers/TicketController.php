<?php
namespace App\Http\Controllers;
use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        return view('tickets.index', ['tickets' => Ticket::latest()->get()]);
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'priority' => 'required|in:low,normal,high',
        ]);
        $ticket = Ticket::create($data);
        LogTicketCreated::dispatch($ticket->id); // mise en file d'attente
        return redirect()->route('tickets.show', $ticket);
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', ['ticket' => $ticket->load('activities')]);
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['status' => 'required|in:new,in_progress,resolved']);
        $ticket->update($data);
        return back();
    }
}