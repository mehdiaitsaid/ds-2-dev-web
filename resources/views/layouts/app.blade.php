<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk Express</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 16px; }
        nav { display: flex; gap: 15px; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        nav a { text-decoration: none; color: #0066cc; font-weight: bold; }
        .alert-ok { background: #e8f5e9; border: 1px solid #2e7d32; padding: 10px; margin-bottom: 16px; color: #1b5e20; }
        .alert-err { background: #ffebee; border: 1px solid #c62828; padding: 10px; margin-bottom: 16px; color: #b71c1c; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { padding: 8px 16px; cursor: pointer; margin-top: 14px; background: #0066cc; color: white; border: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('tickets.index') }}">Liste des demandes</a>
        <a href="{{ route('tickets.create') }}">Nouvelle demande</a>
    </nav>

    @if (session('status'))
        <div class="alert-ok">{{ session('status') }}</div>
    @endif

    @yield('content')
</body>
</html>
