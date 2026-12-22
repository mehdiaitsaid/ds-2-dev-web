<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HelpDesk Express</title>
    <style>
        * { box-sizing: border-box; }
        @keyframes bgMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes up {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes shimmer {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            color: #f3e8ff;
            background: linear-gradient(-45deg, #160c24, #2d1238, #1e1635, #3b173c);
            background-size: 300% 300%;
            animation: bgMove 12s ease infinite;
        }
        .wrap { max-width: 1000px; margin: auto; padding: 0 20px; }
        header { position: sticky; top: 0; z-index: 5; background: #160c24cc; backdrop-filter: blur(12px); border-bottom: 1px solid #f472b626; }
        header .wrap, .head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        header .wrap { padding-top: 16px; padding-bottom: 16px; }
        header a { color: #e9d5ff; text-decoration: none; margin-left: 20px; transition: .25s; }
        header a:hover { color: #f9a8d4; }
        header .logo { margin: 0; font-size: 21px; font-weight: 800; color: white; }
        main { padding-top: 30px; padding-bottom: 40px; animation: up .5s ease; }
        h1 {
            font-size: 32px;
            background: linear-gradient(90deg, #f9a8d4, #d8b4fe, #f9a8d4);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shimmer 5s linear infinite;
        }
        .card, .stat { background: #ffffff0d; border: 1px solid #f472b622; border-radius: 18px; box-shadow: 0 10px 30px #0005; }
        .card { padding: 28px; margin-top: 22px; overflow-x: auto; animation: up .6s ease; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px; }
        .stat { padding: 20px; color: #d8b4fe; border-top: 3px solid #f472b6; transition: .25s; }
        .stat:nth-child(2) { border-top-color: #c084fc; }
        .stat:nth-child(3) { border-top-color: #fbbf24; }
        .stat:nth-child(4) { border-top-color: #34d399; }
        .stat:hover { transform: translateY(-5px); background: #ffffff17; box-shadow: 0 14px 32px #ec489928; }
        .stat b { display: block; font-size: 36px; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 10px; text-align: left; border-bottom: 1px solid #ffffff14; }
        th { font-size: 12px; text-transform: uppercase; color: #d8b4fe; }
        tr { transition: .2s; }
        tr:hover td { background: #f472b60d; }
        td a { color: #f9a8d4; font-weight: 600; text-decoration: none; }
        td a:hover { color: #e9d5ff; text-decoration: underline; }
        label { display: block; font-weight: 600; margin: 18px 0 7px; color: #f3e8ff; }
        input, textarea, select { font: inherit; color: white; background: #1c102d; padding: 11px 13px; border: 1px solid #f472b633; border-radius: 10px; transition: .2s; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #f472b6; box-shadow: 0 0 0 3px #f472b640; }
        .full { width: 100%; }
        .btn {
            display: inline-block;
            font: inherit;
            font-weight: 600;
            color: white;
            border: 0;
            padding: 11px 22px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            background: linear-gradient(90deg, #db2777, #9333ea, #db2777);
            background-size: 200% auto;
            transition: .35s;
        }
        .btn:hover { background-position: right center; transform: translateY(-2px); box-shadow: 0 8px 22px #db277755; }
        .badge { display: inline-block; padding: 5px 13px; border-radius: 20px; font-size: 13px; font-weight: 600; transition: .2s; }
        .badge:hover { transform: scale(1.05); }
        .low, .resolved { background: #10b98126; color: #6ee7b7; }
        .normal, .new { background: #c084fc26; color: #e9d5ff; }
        .in_progress { background: #f59e0b26; color: #fcd34d; }
        .high { background: #f43f5e26; color: #fda4af; }
        .alert { padding: 13px 18px; border-radius: 12px; margin-bottom: 18px; animation: up .4s ease; }
        .timeline { border-left: 3px solid #f472b6; padding: 4px 0 4px 18px; }
        small { color: #d8b4fe; }
    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <a class="logo" href="{{ route('tickets.index') }}">🎧 HelpDesk Express</a>
            <nav>
                <a href="{{ route('tickets.index') }}">Demandes</a>
                <a href="{{ route('tickets.create') }}">Nouvelle demande</a>
            </nav>
        </div>
    </header>
    <main class="wrap">
        @if (session('success'))
            <div class="alert resolved">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert high">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>