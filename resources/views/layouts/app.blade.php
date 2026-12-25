<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Мой магазин')</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 960px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 1rem;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .success {
            background: #d4edda;
            padding: 10px;
            margin-bottom: 1rem;
            border-radius: 4px;
        }

        .error {
            color: #c00;
            font-size: 0.9em;
            margin-top: 4px;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .field {
            margin-bottom: 12px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 4px;
        }

        input,
        textarea {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            max-width: 400px;
        }

        .actions {
            margin-top: 16px;
            display: flex;
            gap: 8px;
        }
    </style>
</head>

<body>
    @include('layouts.navigation')

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="error"
            style="background: #f8d7da; padding: 10px; margin-bottom: 1rem; border-radius: 4px; color: #721c24;">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</body>

</html>