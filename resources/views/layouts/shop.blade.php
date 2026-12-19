<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Магазин')</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1rem;
            background: #eed89d;
        }

        .shop-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #ddd;
        }

        .shop-header a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .shop-header .admin-link {
            font-weight: normal;
            font-size: 14px;
            color: #6c757d;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background: #ebebeb;
        }

        .card-image {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            display: block;
            background: #f0f0f0;
            color: #999;
            font-size: 13px;
        }

        .card-image-placeholder {
            width: 100%;
            aspect-ratio: 1 / 1;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 13px;
        }

        .card-body {
            padding: 12px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 8px;
        }

        .card-price {
            font-size: 18px;
            color: #e02828;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .card-stock {
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
        }

        .card-btn {
            margin-top: auto;
            display: inline-block;
            padding: 8px 12px;
            background: #ff6400;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-align: center;
        }

        .card-btn:hover {
            opacity: 0.9;
        }

        .card-btn-disabled {
            background: #adb5bd;
            cursor: not-allowed;
        }

        .card-btn-disabled:hover {
            opacity: 1;
        }
    </style>
</head>

<body>
    <header class="shop-header">
        <a href="{{ route('catalog.index') }}">Магазин</a>
        @auth
            <a href="{{ route('items.index') }}" class="admin-link">Админка</a>
        @endauth
    </header>

    @yield('content')
</body>

</html>