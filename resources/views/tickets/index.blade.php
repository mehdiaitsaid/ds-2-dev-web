@extends('layouts.app')

@section('title', 'Demandes - HelpDesk Express')

@section('content')
    @include('tickets._badges')

    <h1 class="mb-6 text-2xl font-bold">Demandes de support</h1>

    @if ($tickets->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="mb-4 text-slate-600">Aucune demande pour le moment.</p>
            <a href="{{ route('tickets.create') }}" class="rounded-md bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700">
                Créer la première demande
            </a>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Titre</th>
                        <th class="px-4 py-3 font-semibold">Priorité</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Créée le</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($tickets as $ticket)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-blue-700 hover:underline">
                                    {{ $ticket->title }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $priorityColors[$ticket->priority] ?? '' }}">
                                    {{ $ticket->priorityLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$ticket->status] ?? '' }}">
                                    {{ $ticket->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
