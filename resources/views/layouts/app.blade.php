<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk Express</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #222;
        }
        header {
            background: #1f3a5f;
            color: white;
            padding: 20px 40px;
        }
        header a {
            color: white;
            text-decoration: none;
            font-size: 22px;
            font-weight: bold;
        }
        main {
            max-width: 900px;
            margin: 35px auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
        }
        a, button {
            cursor: pointer;
        }
        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            border: 0;
            border-radius: 5px;
            text-decoration: none;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 18px;
            box-sizing: border-box;
        }
        label {
            font-weight: bold;
        }
        .success {
            background: #dcfce7;
            padding: 12px;
            margin-bottom: 15px;
        }
        .error {
            color: #dc2626;
        }
        .ticket {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('tickets.index') }}">HelpDesk Express</a>
    </header>

    <main>
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
