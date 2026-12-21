<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HelpDesk Express')</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f4f6fb;color:#1f2937;font-family:Arial,sans-serif;line-height:1.5}
        header{background:#172554;color:white;padding:18px 7%;display:flex;justify-content:space-between;align-items:center}
        header a{color:white;text-decoration:none;font-weight:bold}.container{max-width:1050px;margin:32px auto;padding:0 18px}
        .card{background:white;border:1px solid #e5e7eb;border-radius:12px;padding:22px;margin-bottom:18px;box-shadow:0 3px 12px #0f172a0a}
        h1{margin-top:0;color:#172554}.muted{color:#64748b}.btn{display:inline-block;border:0;border-radius:7px;padding:10px 15px;background:#1d4ed8;color:white;text-decoration:none;cursor:pointer;font-size:14px}
        .btn.secondary{background:#475569}.btn.light{background:#e2e8f0;color:#172554}label{display:block;font-weight:bold;margin:14px 0 6px}
        input,textarea,select{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:7px;font:inherit}textarea{min-height:120px}
        .error{color:#b91c1c;font-size:14px;margin-top:4px}.success{background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:16px}
        table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px;border-bottom:1px solid #e5e7eb}th{color:#475569;background:#f8fafc}
        .pill{display:inline-block;border-radius:20px;padding:3px 9px;background:#e0e7ff;color:#3730a3;font-size:12px}.high{background:#fee2e2;color:#991b1b}.low{background:#dcfce7;color:#166534}
        .actions{display:flex;gap:8px;flex-wrap:wrap}.activity{border-left:3px solid #2563eb;padding:8px 14px;margin:12px 0;background:#f8fafc}
        @media(max-width:700px){table{font-size:13px}th,td{padding:8px}.container{margin:18px auto}header{padding:16px}}
    </style>
</head>
<body>
<header><a href="{{ route('tickets.index') }}">HelpDesk Express</a><a href="{{ route('tickets.create') }}">+ Nouvelle demande</a></header>
<main class="container">
    @if(session('success')) <div class="success">{{ session('success') }}</div> @endif
    @yield('content')
</main>
</body>
</html>
