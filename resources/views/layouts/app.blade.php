
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 30px auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        input, textarea, select { display: block; width: 100%; margin-bottom: 10px; padding: 6px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1><a href="{{ route('tickets.index') }}">HelpDesk Express</a></h1>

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