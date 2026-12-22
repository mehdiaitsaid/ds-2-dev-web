<meta charset="utf-8">
<h1>Nouvelle demande</h1>
@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach
<form method="POST" action="{{ route('tickets.store') }}">
    @csrf
    <p>Titre : <input name="title" value="{{ old('title') }}"></p>
    <p>Description : <textarea name="description">{{ old('description') }}</textarea></p>
    <p>Priorité :
        <select name="priority">
            <option value="low">Basse</option>
            <option value="normal" selected>Normale</option>
            <option value="high">Haute</option>
        </select>
    </p>
    <button>Créer</button>
</form>