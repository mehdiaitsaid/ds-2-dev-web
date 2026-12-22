<h1>Nouvelle demande</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('tickets.store') }}">
    @csrf
    <p><input name="title" placeholder="Titre" value="{{ old('title') }}"></p>
    <p><textarea name="description" placeholder="Description">{{ old('description') }}</textarea></p>
    <p>
        <select name="priority">
            @foreach (['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute'] as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </p>
    <button>Créer</button>
</form>