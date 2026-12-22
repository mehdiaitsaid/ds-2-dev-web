<h1>Créer une demande</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <label>Titre</label>
    <input type="text" name="title" value="{{ old('title') }}">

    <br><br>

    <label>Description</label>
    <textarea name="description">{{ old('description') }}</textarea>

    <br><br>

    <label>Priorité</label>
    <select name="priority">
        <option value="low">Low</option>
        <option value="normal">Normal</option>
        <option value="high">High</option>
    </select>

    <br><br>

    <button type="submit">Créer</button>
</form>