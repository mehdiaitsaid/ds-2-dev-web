@extends('layouts.app')

@section('title', 'Modifier ' . $ticket->reference . ' — HelpDesk Express')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier {{ $ticket->reference }}</h1>

    <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 max-w-2xl">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Sujet</label>
            <input type="text" name="subject" value="{{ old('subject', $ticket->subject) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Statut</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach (['open', 'in_progress', 'resolved', 'closed'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $ticket->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Priorité</label>
                <select name="priority" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach (['low', 'medium', 'high', 'urgent'] as $priority)
                        <option value="{{ $priority }}" @selected(old('priority', $ticket->priority) === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="5" required
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $ticket->description) }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Mettre à jour
            </button>
            <a href="{{ route('tickets.show', $ticket) }}" class="px-4 py-2 text-sm text-slate-600 hover:underline">Annuler</a>
        </div>
    </form>
@endsection
