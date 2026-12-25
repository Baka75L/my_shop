<!DOCTYPE html>
@inject('cartService', 'App\Services\Cart')
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Магазин')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        .alert-success {
            background: #d4edda;
            padding: 10px;
            margin-bottom: 1rem;
            border-radius: 4px;
        }

        .alert-error {
            background: #f8d7da;
            padding: 10px;
            margin-bottom: 1rem;
            border-radius: 4px;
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

        .btn-secondary {
            background: #6c757d;
        }

        /* Toast-уведомления */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .toast {
            padding: 12px 16px;
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            opacity: 0;
            transform: translateX(24px);
            transition: opacity 0.3s, transform 0.3s;
            max-width: 340px;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(0);
        }

        .toast-success {
            background: #198754;
        }

        .toast-error {
            background: #dc3545;
        }

        .floating-cart {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1000;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #0d6efd;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.15s;
        }

        .floating-cart:hover {
            transform: scale(1.08);
        }

        .floating-cart svg {
            width: 26px;
            height: 26px;
        }

        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #dc3545;
            color: #fff;
            font-size: 12px;
            font-weight: bold;
            min-width: 20px;
            height: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
        }

        .cart-badge.hidden {
            display: none;
        }

        .field {
            margin-bottom: 12px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            max-width: 400px;
        }

        .error {
            color: #c00;
            font-size: 0.9em;
            margin-top: 4px;
        }

        body {
            padding-bottom: 90px;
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

    <!-- @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif -->
    <!-- @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif -->

    @yield('content')

    <a href="{{ route('cart.index') }}" class="floating-cart" title="Корзина">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
        </svg>
        <span class="cart-badge {{ $cartService->count() > 0 ? '' : 'hidden' }}">{{ $cartService->count() }}</span>
    </a>

    <div class="toast-container" id="toast-container"></div>

    <script>
        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const toastContainer = document.getElementById('toast-container');

            function showToast(message, type) {
                const toast = document.createElement('div');
                toast.className = 'toast ' + (type === 'error' ? 'toast-error' : 'toast-success');
                toast.textContent = message;
                toastContainer.appendChild(toast);
                requestAnimationFrame(() => toast.classList.add('show'));
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 300);
                }, 3500);
            }

            function updateCartBadges(count) {
                document.querySelectorAll('.cart-badge').forEach(el => {
                    el.textContent = count;
                    el.classList.toggle('hidden', count <= 0);
                });
            }

            document.querySelectorAll('form[data-cart-form]').forEach(form => {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: new FormData(form),
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();
                        updateCartBadges(data.cartCount);
                        showToast(data.message, data.type);
                    } catch (err) {
                        showToast('Ошибка при добавлении товара', 'error');
                    }
                });
            });


            function formatMoney(value) {
                return new Intl.NumberFormat('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                }).format(value);
            }

            document.querySelectorAll('form[data-cart-update]').forEach(form => {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: new FormData(form),
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();

                        const row = form.closest('tr');
                        row.querySelector('.line-total').textContent = formatMoney(data.lineTotal) + ' ₽';
                        row.querySelector('input[name="amount"]').value = data.amount;
                        document.querySelector('.cart-total').textContent = formatMoney(data.cartTotal) + ' ₽';
                        updateCartBadges(data.cartCount);

                        if (data.limited && data.message) {
                            showToast(data.message, 'error');
                        }

                        if (data.removed) {
                            row.remove();
                        }

                        if (data.cartCount === 0) {
                            location.reload();
                        }
                    } catch (err) {
                        showToast('Ошибка при обновлении корзины', 'error');
                    }
                });
            });

            document.querySelectorAll('form[data-cart-remove]').forEach(form => {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: new FormData(form),
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();

                        form.closest('tr').remove();
                        document.querySelector('.cart-total').textContent = formatMoney(data.cartTotal) + ' ₽';
                        updateCartBadges(data.cartCount);

                        if (data.cartCount === 0) {
                            location.reload();
                        }
                    } catch (err) {
                        showToast('Ошибка при удалении товара', 'error');
                    }
                });
            });


            @if(session('success'))
                showToast(@json(session('success')), 'success');
            @endif
            @if(session('error'))
                showToast(@json(session('error')), 'error');
            @endif
})();
    </script>
</body>

</html>