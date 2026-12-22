<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>HelpDesk Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            color: #1e293b;
        }

        .navbar {
            background: #0f172a;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }

        .btn {
            border-radius: 8px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px;
        }

        .table th {
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="{{ route('tickets.index') }}">
            HelpDesk Express
        </a>

        <a href="{{ route('tickets.index') }}"
           class="text-white text-decoration-none">
            Demandes
        </a>
    </div>
</nav>

<main class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</main>

</body>
</html>