@extends('layouts.app')

@section('title', $ticket->title.' - HelpDesk Express')

@section('content')
    @include('tickets._badges')

    <a href="{{ route('tickets.index') }}" class="text-sm text-blue-700 hover:underline">&larr; Retour à la liste</a>

    <div class="mt-2 grid gap-6 md:grid-cols-3">
        <section class="rounded-lg border border-slate-200 bg-white p-6 md:col-span-2">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $priorityColors[$ticket->priority] ?? '' }}">
                    Priorité : {{ $ticket->priorityLabel() }}
                </span>
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$ticket->status] ?? '' }}">
                    {{ $ticket->statusLabel() }}
                </span>
            </div>

            <h1 class="mb-2 text-2xl font-bold">{{ $ticket->title }}</h1>
            <p class="mb-6 text-sm text-slate-500">Créée le {{ $ticket->created_at->format('d/m/Y à H:i') }}</p>
            <p class="whitespace-pre-line">{{ $ticket->description }}</p>
        </section>

        <aside class="space-y-6">
            <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="rounded-lg border border-slate-200 bg-white p-5">
                @csrf
                @method('PATCH')

                <label for="status" class="mb-1 block font-semibold">Statut</label>
                <select id="status" name="status" class="mb-3 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                    @foreach (\App\Models\Ticket::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mb-3 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit" class="w-full rounded-md bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700">
                    Mettre à jour
                </button>
            </form>

            <section class="rounded-lg border border-slate-200 bg-white p-5">
                <h2 class="mb-3 font-semibold">Historique</h2>

                @forelse ($activities as $activity)
                    <div class="border-l-2 border-slate-300 pb-3 pl-3">
                        <p>{{ $activity->message }}</p>
                        <p class="text-xs text-slate-500">{{ $activity->created_at->format('d/m/Y à H:i:s') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">
                        Aucune activité pour le moment. L'événement de création apparaîtra après le traitement par le worker
                        (<code>php artisan queue:work</code>).
                    </p>
                @endforelse
            </section>
        </aside>
    </div>
@endsection
