@extends('layouts.app')

@section('title', $ticket->reference . ' — HelpDesk Express')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <p class="font-mono text-sm text-slate-500">{{ $ticket->reference }}</p>
            <h1 class="text-2xl font-bold">{{ $ticket->subject }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('tickets.edit', $ticket) }}"
               class="bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Modifier</a>
            <a href="{{ route('tickets.index') }}"
               class="bg-white border border-slate-300 text-sm px-4 py-2 rounded-lg">Retour</a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 space-y-3">
        <div class="flex gap-4 text-sm text-slate-600">
            <span><strong>Statut :</strong> {{ $ticket->status }}</span>
            <span><strong>Priorité :</strong> {{ $ticket->priority }}</span>
            @if ($ticket->resolved_at)
                <span><strong>Résolu le :</strong> {{ $ticket->resolved_at->format('d/m/Y H:i') }}</span>
            @endif
        </div>
        <p class="whitespace-pre-line text-slate-800">{{ $ticket->description }}</p>
    </div>

    <h2 class="text-lg font-bold mb-3">Historique d'activité</h2>
    <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-200">
        @forelse ($ticket->activities as $activity)
            <div class="p-4 text-sm">
                <div class="flex justify-between text-slate-500 text-xs mb-1">
                    <span class="font-semibold text-slate-700">{{ $activity->type }}</span>
                    <span>{{ $activity->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <p class="text-slate-800">{{ $activity->body }}</p>
            </div>
        @empty
            <div class="p-4 text-sm text-slate-500">Aucune activité enregistrée.</div>
        @endforelse
    </div>
@endsection
