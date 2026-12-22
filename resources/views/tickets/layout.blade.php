<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HelpDesk Express')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6fb;
            color: #253247;
            font-family: Arial, sans-serif;
        }

        /* Header */
        .top {
            background: #142b4a;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
        }

        .top a {
            color: white;
            text-decoration: none;
            font-size: 21px;
            letter-spacing: 0.3px;
        }

        .top span {
            color: #cbd5e1;
            font-size: 14px;
        }

        /* Main container */
        .container {
            max-width: 1100px;
            margin: 42px auto;
            padding: 0 22px;
        }

        /* Page heading */
        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            color: #142b4a;
        }

        h2 {
            color: #142b4a;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 19px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn.secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn.secondary:hover {
            background: #cbd5e1;
        }

        /* Cards */
        .card {
            background: white;
            border: 1px solid #e5eaf1;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(20, 43, 74, 0.05);
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            text-align: left;
            padding: 16px;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            background: #edf3fa;
            color: #40536b;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        td {
            font-size: 14px;
        }

        tr:hover td {
            background: #f8faff;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #e8eef5;
            font-size: 12px;
            font-weight: bold;
        }

        .high {
            background: #fee2e2;
            color: #a61b1b;
        }

        .normal {
            background: #fef3c7;
            color: #854d0e;
        }

        .low {
            background: #dcfce7;
            color: #166534;
        }

        /* Messages */
        .success {
            padding: 14px 17px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 9px;
            margin-bottom: 22px;
        }

        .errors {
            padding: 14px 17px;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 9px;
            margin-bottom: 22px;
        }

        .errors ul {
            margin-bottom: 0;
        }

        /* Forms */
        label {
            display: block;
            margin: 17px 0 8px;
            font-weight: bold;
            font-size: 14px;
            color: #334155;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
            background: white;
            color: #253247;
            transition: 0.2s;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        /* Activity history */
        .activity {
            border-left: 3px solid #2563eb;
            padding: 12px 0 12px 17px;
            margin: 15px 0;
            background: #f8faff;
            border-radius: 0 8px 8px 0;
        }

        .muted {
            color: #64748b;
            font-size: 13px;
        }

        /* Links */
        a {
            color: #2563eb;
        }

        /* Responsive design */
        @media (max-width: 650px) {
            .top {
                padding: 18px 20px;
                gap: 10px;
            }

            .top a {
                font-size: 18px;
            }

            .top span {
                font-size: 12px;
            }

            .container {
                margin: 25px auto;
                padding: 0 15px;
            }

            .head {
                align-items: flex-start;
                flex-direction: column;
            }

            h1 {
                font-size: 23px;
            }

            .card {
                padding: 18px;
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }
        }
    </style>
</head>

<body>

<header class="top">
    <a href="{{ route('tickets.index') }}">
        <strong>HelpDesk Express</strong>
    </a>

    <span>Gestion des demandes</span>
</header>

<main class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong>Veuillez corriger les erreurs :</strong>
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