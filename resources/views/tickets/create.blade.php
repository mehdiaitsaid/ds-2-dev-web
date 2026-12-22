@extends('layouts.app')

@section('title', 'Nouveau ticket — HelpDesk Express')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Créer un ticket</h1>

    <form action="{{ route('tickets.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 max-w-2xl">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Sujet</label>
            <input type="text" name="subject" value="{{ old('subject') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Priorité</label>
            <select name="priority" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach (['low', 'medium', 'high', 'urgent'] as $priority)
                    <option value="{{ $priority }}" @selected(old('priority', 'medium') === $priority)>{{ $priority }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="5" required
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Enregistrer
            </button>
            <a href="{{ route('tickets.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:underline">Annuler</a>
        </div>
    </form>
@endsection
