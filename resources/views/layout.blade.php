<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HelpDesk Express</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 0 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        input, textarea, select { display: block; margin: 5px 0 12px; padding: 6px; width: 100%; box-sizing: border-box; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>HelpDesk Express</h1>
    <p>
        <a href="{{ route('tickets.index') }}">Liste</a> |
        <a href="{{ route('tickets.create') }}">Nouvelle demande</a>
    </p>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul class="error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</body>
</html>
