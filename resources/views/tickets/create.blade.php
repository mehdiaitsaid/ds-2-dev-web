@extends('layouts.app')

@section('title', 'Nouvelle demande - HelpDesk Express')

@section('content')
    <a href="{{ route('tickets.index') }}" class="text-sm text-blue-700 hover:underline">&larr; Retour à la liste</a>

    <h1 class="mb-6 mt-2 text-2xl font-bold">Nouvelle demande</h1>

    @if ($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-800">
            <p class="font-semibold">Le formulaire contient des erreurs :</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tickets.store') }}" class="space-y-5 rounded-lg border border-slate-200 bg-white p-6">
        @csrf

        <div>
            <label for="title" class="mb-1 block font-semibold">Titre</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}"
                class="w-full rounded-md border px-3 py-2 @error('title') border-red-500 @else border-slate-300 @enderror">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="mb-1 block font-semibold">Description</label>
            <textarea id="description" name="description" rows="5"
                class="w-full rounded-md border px-3 py-2 @error('description') border-red-500 @else border-slate-300 @enderror">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="priority" class="mb-1 block font-semibold">Priorité</label>
            <select id="priority" name="priority"
                class="w-full rounded-md border bg-white px-3 py-2 @error('priority') border-red-500 @else border-slate-300 @enderror">
                @foreach (\App\Models\Ticket::PRIORITIES as $value => $label)
                    <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('priority')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="rounded-md bg-slate-900 px-5 py-2.5 font-semibold text-white hover:bg-slate-700">
            Créer la demande
        </button>
    </form>
@endsection
