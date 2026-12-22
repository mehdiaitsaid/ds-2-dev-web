@extends('layouts.app')

@section('title', 'Tickets — HelpDesk Express')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold">Liste des tickets</h1>

        <form method="GET" action="{{ route('tickets.index') }}" class="flex flex-wrap gap-2">
            <select name="status" class="rounded-lg border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Tous les statuts</option>
                @foreach (['open', 'in_progress', 'resolved', 'closed'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>

            <select name="priority" class="rounded-lg border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Toutes les priorités</option>
                @foreach (['low', 'medium', 'high', 'urgent'] as $priority)
                    <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">
                Filtrer
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3">Référence</th>
                    <th class="px-4 py-3">Sujet</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Priorité</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($tickets as $ticket)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $ticket->reference }}</td>
                        <td class="px-4 py-3 font-medium">
                            <a href="{{ route('tickets.show', $ticket) }}" class="hover:underline">
                                {{ $ticket->subject }}
                            </a>
                        </td>
                        <td class="px-4 py-3">{{ $ticket->status }}</td>
                        <td class="px-4 py-3">{{ $ticket->priority }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('tickets.edit', $ticket) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer ce ticket ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                            Aucun ticket pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $tickets->links() }}
    </div>
@endsection
