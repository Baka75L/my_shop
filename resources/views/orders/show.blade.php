@extends('layouts.app')

@section('title', 'Заказ №' . $order->id)

@section('content')
    <h1>Заказ №{{ $order->id }}</h1>

    <p><strong>Дата:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>

    <h2>Покупатель</h2>
    <p><strong>Имя:</strong> {{ $order->customer_name ?: '—' }}</p>
    <p><strong>Телефон:</strong> {{ $order->customer_phone ?: '—' }}</p>
    <p><strong>Email:</strong> {{ $order->customer_email ?: '—' }}</p>
    @if($order->note)
        <p><strong>Комментарий:</strong> {{ $order->note }}</p>
    @endif

    <h2>Статус</h2>
    <p>
        @if($order->status === \App\Models\Order::STATUS_PENDING)
            <span style="color: #b8860b;">Ожидает подтверждения</span>
        @elseif($order->status === \App\Models\Order::STATUS_CONFIRMED)
            <span style="color: green;">Подтверждён</span>
        @elseif($order->status === \App\Models\Order::STATUS_CANCELLED)
            <span style="color: #c00;">Отменён</span>
        @else
            {{ $order->status }}
        @endif
    </p>

    @if($order->status === \App\Models\Order::STATUS_PENDING)
        <hr style="margin: 2rem 0;">

        <form action="{{ route('orders.confirm', $order) }}" method="POST"
            onsubmit="return confirm('Подтвердить заказ №{{ $order->id }}? Товар будет списан, продажа записана в журнал.');">
            @csrf
            <button type="submit" class="btn">Подтвердить заказ</button>
        </form>
    @endif

    <h2>Позиции заказа</h2>
    <table>
        <thead>
            <tr>
                <th>Товар</th>
                <th>Кол-во</th>
                <th>Цена продажи</th>
                <th>Закупочная</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>
                        @if($item->product)
                            <a href="{{ route('items.show', $item->product) }}">{{ $item->product->name }}</a>
                        @else
                            <em>товар удалён</em>
                        @endif
                    </td>
                    <td>{{ $item->amount }}</td>
                    <td>
                        @if($order->status === \App\Models\Order::STATUS_PENDING)
                            <form action="{{ route('orders.items.update', [$order, $item]) }}" method="POST"
                                style="display: flex; gap: 6px; align-items: center;">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="price" step="0.01" min="0" value="{{ $item->sale_price }}"
                                    style="width: 90px; padding: 4px;">
                                <button type="submit" class="btn btn-secondary" style="padding: 4px 8px; font-size: 13px;">
                                    Сохранить
                                </button>
                            </form>
                        @else
                            {{ number_format($item->sale_price, 2, ',', ' ') }} ₽
                        @endif
                    </td>
                    <td>{{ number_format($item->purchase_price, 2, ',', ' ') }} ₽</td>
                    <td>{{ number_format($item->total, 2, ',', ' ') }} ₽</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align: right;">Итого:</th>
                <th>{{ number_format($order->total, 2, ',', ' ') }} ₽</th>
            </tr>
        </tfoot>
    </table>

    <div class="actions" style="margin-top: 1rem;">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">К списку заказов</a>
    </div>
@endsection