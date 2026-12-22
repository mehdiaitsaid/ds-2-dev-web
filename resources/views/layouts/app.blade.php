<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express</title>
</head>
<body>
    <nav>
        <a href="{{ route('tickets.index') }}">Demandes</a> |
        <a href="{{ route('tickets.create') }}">Nouvelle demande</a>
    </nav>
    <hr>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</body>
</html>
