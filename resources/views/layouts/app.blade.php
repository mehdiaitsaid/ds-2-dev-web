<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HelpDesk Express')</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #0f172a;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
            display: flex;
            min-height: 100vh;
        }

        aside {
            width: 240px;
            background: #020617;
            padding: 30px 20px;
            border-right: 1px solid #334155;
        }

        .brand {
            color: #2dd4bf;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        nav a {
            display: block;
            color: #e2e8f0;
            text-decoration: none;
            padding: 12px;
            margin: 8px 0;
            border-radius: 7px;
        }

        nav a:hover {
            background: #1e293b;
            color: #2dd4bf;
        }

        main {
            flex: 1;
            padding: 40px;
            max-width: 1200px;
        }

        h1 {
            border-left: 5px solid #2dd4bf;
            padding-left: 15px;
        }

        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .success {
            background: #064e3b;
            color: #a7f3d0;
        }

        .error {
            background: #4c0519;
            color: #fecdd3;
        }

        .button {
            display: inline-block;
            background: #2dd4bf;
            color: #042f2e;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            background: #0f172a;
            color: white;
            border: 1px solid #334155;
            border-radius: 6px;
        }

        label {
            display: block;
            margin-top: 18px;
        }

        @media(max-width:700px) {
            body { display: block; }
            aside { width: 100%; }
            main { padding: 20px; }
        }
    </style>
</head>

<body>
    <aside>
        <div class="brand">HelpDesk Express</div>

        <nav>
            <a href="{{ route('tickets.index') }}">Accueil</a>
            <a href="{{ route('tickets.create') }}">+ Nouvelle demande</a>
        </nav>
    </aside>

    <main>
        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>