<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | HelpDesk Express</title>
    <style>
        :root {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #f3f4f6;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        * { box-sizing: border-box; }
        body { min-width: 320px; min-height: 100vh; margin: 0; }
        a { color: #155eef; }
        .topbar { height: 48px; display: flex; align-items: center; padding: 0 24px; background: #171a22; }
        .brand { color: #fff; font-size: 13px; font-weight: 700; text-decoration: none; }
        .page { width: min(100% - 32px, 100%); margin: 0 auto; padding: 24px 0 48px; }
        .page--list { max-width: 758px; }
        .page--form { max-width: 466px; }
        .page--detail { max-width: 584px; }
        .page-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 15px; }
        h2 { margin: 0 0 14px; font-size: 20px; line-height: 1.3; }
        .page-heading h2 { margin: 0; }
        .button { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; padding: 0 15px; border: 0; border-radius: 5px; background: #244fe5; color: #fff; font: inherit; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .button:hover { background: #1c43ca; }
        .card { border: 1px solid #dfe3e9; border-radius: 8px; background: #fff; }
        .table-card { padding: 16px 17px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 11px 0; border-top: 1px solid #eceef2; text-align: left; white-space: nowrap; }
        th { font-weight: 700; }
        td a { text-decoration: underline; }
        .empty-cell { color: #5b6472; text-align: center; white-space: normal; }
        .status { display: inline-block; padding: 4px 9px; border-radius: 999px; font-size: 11px; line-height: 1; }
        .status--new { background: #dbeafe; color: #174ea6; }
        .status--in_progress { background: #ffedd5; color: #9a3412; }
        .status--resolved { background: #dcfce7; color: #166534; }
        .form-card { padding: 18px 17px 17px; }
        .validation-summary { margin: 0 0 13px; padding: 10px; border-radius: 5px; background: #fee2e2; color: #991b1b; font-size: 12px; }
        .field { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-size: 12px; }
        input, textarea, select { display: block; width: 100%; border: 1px solid #b9c1ce; border-radius: 5px; background: #fff; color: #111827; font: inherit; font-size: 13px; }
        input, select { height: 33px; padding: 0 11px; }
        textarea { min-height: 95px; padding: 9px 11px; resize: vertical; }
        input:focus, textarea:focus, select:focus { border-color: #244fe5; outline: 2px solid #244fe533; }
        input[aria-invalid="true"], textarea[aria-invalid="true"], select[aria-invalid="true"] { border-color: #ef4444; }
        .error { margin: 4px 0 0; color: #b91c1c; font-size: 11px; }
        .form-actions { display: flex; align-items: center; gap: 12px; margin-top: 4px; }
        .form-actions .button { min-height: 33px; }
        .cancel-link, .back-link { font-size: 12px; }
        .back-link { display: inline-block; margin-bottom: 17px; }
        .ticket-card { padding: 17px; }
        .ticket-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 12px; }
        .ticket-description { margin: 14px 0 0; font-size: 12px; line-height: 1.5; white-space: pre-line; }
        .status-card { margin-top: 14px; padding: 17px; }
        .status-form { display: flex; align-items: center; gap: 10px; }
        .status-form label { margin: 0; }
        .status-form select { width: auto; min-width: 77px; height: 32px; }
        .status-form .button { min-height: 32px; }
        .history-card { margin-top: 14px; padding: 17px; }
        .history-card h3 { margin: 0 0 11px; padding-bottom: 11px; border-bottom: 1px solid #eceef2; font-size: 14px; }
        .history-list { margin: 0; padding: 0; list-style: none; font-size: 12px; }
        .history-list li + li { margin-top: 12px; }
        .history-date { display: block; margin-top: 3px; color: #667085; font-size: 11px; }
        .notice { margin: 0 0 14px; padding: 10px; border-radius: 5px; background: #dcfce7; color: #166534; font-size: 12px; }

        @media (max-width: 540px) {
            .topbar { padding: 0 16px; }
            .page { padding-top: 20px; }
            .page-heading { align-items: flex-start; }
            .page-heading h2 { font-size: 18px; }
            .page-heading .button { min-height: 34px; padding: 0 10px; font-size: 12px; white-space: nowrap; }
            .table-card { padding: 12px; }
            th, td { padding-right: 14px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('tickets.index') }}">HelpDesk Express</a>
    </header>

    <main class="page @yield('page-class')">
        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
