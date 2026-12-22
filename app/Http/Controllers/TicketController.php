<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Jobs\LogTicketCreated;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Afficher la liste des tickets
    public function index()
    {
        $tickets = Ticket::all();

        return view('tickets.index', compact('tickets'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('tickets.create');
    }

    // Enregistrer un nouveau ticket
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'priority' => 'required|string',
        ]);

        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
        ]);

        LogTicketCreated::dispatch($ticket);

        return redirect()->back()->with('success', 'Ticket créé avec succès');
    }

    // Afficher les détails d'un ticket
    public function show(string $id)
    {
        $ticket = Ticket::with('activities')->findOrFail($id);

        return view('tickets.show', compact('ticket'));
    }

    // Formulaire de modification
    public function edit(string $id)
    {
        $ticket = Ticket::findOrFail($id);

        return view('tickets.edit', compact('ticket'));
    }

    // Modifier un ticket
    public function update(Request $request, string $id)
    {
        $ticket = Ticket::findOrFail($id);

        $request->validate([
            'status' => 'required|string',
        ]);

        $ticket->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Ticket modifié avec succès');
    }

    // Supprimer un ticket
    public function destroy(string $id)
    {
        $ticket = Ticket::findOrFail($id);

        $ticket->delete();

        return redirect()->route('tickets.index');
    }
}
