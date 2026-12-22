<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk Express</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        header { background: #1f2937; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fff; text-decoration: none; margin-left: 16px; }
        header .brand { font-weight: bold; font-size: 18px; margin-left: 0; }
        main { max-width: 900px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 10px; text-align: left; }
        th { background: #f9fafb; }
        .btn { display: inline-block; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-secondary { background: #6b7280; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .field { margin-bottom: 16px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; }
        input[type="text"], textarea, select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        .error-text { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 12px; background: #e5e7eb; }
        .card { border: 1px solid #e5e7eb; border-radius: 6px; padding: 16px; margin-top: 16px; }
        ul.activities { padding-left: 20px; }
        ul.activities li { margin-bottom: 8px; }
        .inline-form { display: flex; gap: 10px; align-items: center; }
        .inline-form select { width: auto; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('tickets.index') }}" class="brand">HelpDesk Express</a>
        <nav>
            <a href="{{ route('tickets.index') }}">Demandes</a>
            <a href="{{ route('tickets.create') }}">Nouvelle demande</a>
        </nav>
    </header>
    <main>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>