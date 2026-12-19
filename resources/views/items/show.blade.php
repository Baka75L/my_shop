@extends('layouts.app')

@section('title', $item->name)

@section('content')
    @if($errors->any())
        <div style="background:#f8d7da; padding:10px; margin-bottom:1rem; border-radius:4px;">
            <strong>Ошибки:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <h1>{{ $item->name }}</h1>

    @if($item->image)
        <div style="margin: 1rem 0;">
            <img src="{{ $item->image }}" alt="{{ $item->name }}"
                style="max-width: 100%; max-height: 400px; border-radius: 8px; object-fit: contain;">
        </div>
    @endif
    <p><strong>Закупочная цена:</strong> {{ number_format($item->purchase_price, 2, ',', ' ') }} ₽</p>
    <p><strong>Продажная цена:</strong> {{ number_format($item->price, 2, ',', ' ') }} ₽</p>
    <p><strong>Остаток:</strong> {{ $item->amount }}</p>
    <p><strong>Описание:</strong><br>{{ $item->description ?: '—' }}</p>
    <p><strong>Создан:</strong> {{ $item->created_at->format('d.m.Y H:i') }}</p>


    <hr style="margin: 2rem 0;">

    <h2>Сводка по товару</h2>

    <table>
        <tr>
            <th>Всего закуплено</th>
            <td>{{ $totalReceived }} шт.</td>
            <th>Потрачено на закупки</th>
            <td>{{ number_format($totalSpent, 2, ',', ' ') }} ₽</td>
        </tr>
        <tr>
            <th>Всего продано</th>
            <td>{{ $totalSold }} шт.</td>
            <th>Выручка</th>
            <td>{{ number_format($totalRevenue, 2, ',', ' ') }} ₽</td>
        </tr>
        <tr>
            <th>Остаток сейчас</th>
            <td>{{ $item->amount }} шт.</td>
            <th>Прибыль</th>
            <td style="color: {{ $totalProfit >= 0 ? 'green' : 'red' }};">
                {{ number_format($totalProfit, 2, ',', ' ') }} ₽
            </td>
        </tr>
    </table>

    <hr style="margin: 2rem 0;">

    <h2>История поступлений</h2>

    @if($item->stockReceipts->isEmpty())
        <p style="color: #999;">Поступлений ещё не было.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Кол-во</th>
                    <th>Закупочная цена</th>
                    <th>Сумма</th>
                    <th>Примечание</th>
                </tr>
            </thead>
            <tbody>
                @foreach($item->stockReceipts->sortByDesc('created_at') as $receipt)
                    <tr>
                        <td>{{ $receipt->created_at->format('d.m.Y H:i') }}</td>
                        <td>{{ $receipt->amount }}</td>
                        <td>{{ number_format($receipt->purchase_price, 2, ',', ' ') }} ₽</td>
                        <td>{{ number_format($receipt->total_cost, 2, ',', ' ') }} ₽</td>
                        <td>{{ $receipt->note ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr style="margin: 2rem 0;">

    <h2>История продаж</h2>

    @if($item->sales->isEmpty())
        <p style="color: #999;">Продаж ещё не было.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Кол-во</th>
                    <th>Цена продажи</th>
                    <th>Выручка</th>
                    <th>Себестоимость</th>
                    <th>Прибыль</th>
                    <th>Примечание</th>
                </tr>
            </thead>
            <tbody>
                @foreach($item->sales->sortByDesc('created_at') as $sale)
                    <tr>
                        <td>{{ $sale->created_at->format('d.m.Y H:i') }}</td>
                        <td>{{ $sale->amount }}</td>
                        <td>{{ number_format($sale->sale_price, 2, ',', ' ') }} ₽</td>
                        <td>{{ number_format($sale->total_revenue, 2, ',', ' ') }} ₽</td>
                        <td>{{ number_format($sale->total_cost, 2, ',', ' ') }} ₽</td>
                        <td style="color: {{ $sale->profit >= 0 ? 'green' : 'red' }};">
                            {{ number_format($sale->profit, 2, ',', ' ') }} ₽
                        </td>
                        <td>{{ $sale->note ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif



    <hr style="margin: 2rem 0;">

    <h2>Оформить поступление</h2>

    <form action="{{ route('items.restock', $item) }}" method="POST">
        @csrf

        <div class="field">
            <label>Количество:</label>
            <input type="number" name="amount" min="1" value="{{ old('amount', 1) }}">
            @error('amount')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label>Закупочная цена за единицу:</label>
            <input type="number" step="0.01" name="purchase_price"
                value="{{ old('purchase_price', $item->purchase_price) }}">
            @error('purchase_price')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label>Примечание :</label>
            <input type="text" name="note" value="{{ old('note') }}">
            @error('note')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn">Оформить поступление</button>
    </form>

    <hr style="margin: 2rem 0;">

    <h2>Оформить продажу</h2>

    @if($item->amount <= 0)
        <p style="color: #999;">Товара нет на складе — продать нельзя. Сначала оформите поступление.</p>
    @else
        <p style="color: #666;">Доступно на складе: <strong>{{ $item->amount }} шт.</strong></p>

        <form action="{{ route('items.sell', $item) }}" method="POST">
            @csrf

            <div class="field">
                <label>Количество:</label>
                <input type="number" name="amount" min="1" max="{{ $item->amount }}" value="{{ old('amount', 1) }}">
                @error('amount')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label>Цена продажи за единицу:</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $item->price) }}">
                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label>Примечание:</label>
                <input type="text" name="note" value="{{ old('note') }}">
                @error('note')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn">Оформить продажу</button>
        </form>
    @endif

    <div class="actions">
        <a href="{{ route('items.edit', $item) }}" class="btn">Изменить</a>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">К списку</a>
    </div>
@endsection