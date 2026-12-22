<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HelpDesk Express')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        header {
            background: #1e3a8a;
            color: #fff;
            padding: 1rem 1.5rem;
        }
        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0;
            margin: 0 auto;
        }
        .brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
        }
        nav { display: flex; gap: 1rem; align-items: center; }
        nav a { color: #dbeafe; text-decoration: none; font-weight: 500; }
        nav a:hover { color: #fff; }
        .container { max-width: 960px; margin: 2rem auto; padding: 0 1.25rem; }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        h1, h2 { margin-top: 0; color: #111827; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th { background: #f9fafb; font-size: 0.9rem; color: #374151; }
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            border: none;
            cursor: pointer;
        }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #e5e7eb; color: #1f2937; }
        .btn-secondary:hover { background: #d1d5db; }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 0.85rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 0.85rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
        }
        .alert-error ul { margin: 0.4rem 0 0 1.2rem; padding: 0; }
        .field { margin-bottom: 1.1rem; }
        .field label { display: block; font-weight: 600; margin-bottom: 0.35rem; }
        .field input, .field textarea, .field select {
            width: 100%;
            padding: 0.6rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font: inherit;
        }
        .field textarea { min-height: 130px; resize: vertical; }
        .error-text { color: #b91c1c; font-size: 0.88rem; margin-top: 0.3rem; }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
        }
        .badge-low { background: #e5e7eb; color: #374151; }
        .badge-normal { background: #dbeafe; color: #1e40af; }
        .badge-high { background: #fee2e2; color: #991b1b; }
        .badge-new { background: #fef3c7; color: #92400e; }
        .badge-in_progress { background: #dbeafe; color: #1e40af; }
        .badge-resolved { background: #dcfce7; color: #166534; }
        .meta { display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; color: #4b5563; font-size: 0.92rem; margin-bottom: 1rem; }
        .description {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 1rem;
            white-space: pre-line;
            line-height: 1.5;
        }
        .status-form { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; }
        .status-form select { width: auto; min-width: 180px; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; font: inherit; }
        .timeline { list-style: none; padding: 0; margin: 0; }
        .timeline li {
            border-left: 3px solid #2563eb;
            padding: 0.6rem 0 0.6rem 1rem;
            margin-bottom: 0.75rem;
            background: #f9fafb;
            border-radius: 0 6px 6px 0;
        }
        .timeline small { display: block; color: #6b7280; margin-top: 0.25rem; }
        .muted { color: #6b7280; }
        a.link { color: #2563eb; text-decoration: none; font-weight: 500; }
        a.link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <a href="{{ route('tickets.index') }}" class="brand">HelpDesk Express</a>
            <nav>
                <a href="{{ route('tickets.index') }}">Liste des demandes</a>
                <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Nouvelle demande</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>