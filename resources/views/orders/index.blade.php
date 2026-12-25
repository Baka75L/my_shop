@extends('layouts.app')

@section('title', 'Заказы')

@section('content')
    <h1>Заказы</h1>

    @if($orders->isEmpty())
        <p style="color: #999;">Заказов пока нет.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <th>Дата</th>
                    <th>Покупатель</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>{{ $order->customer_name ?: '—' }}</td>
                        <td>{{ number_format($order->total, 2, ',', ' ') }} ₽</td>
                        <td>
                            @if($order->status === \App\Models\Order::STATUS_PENDING)
                                <span style="color: #b8860b;">Ожидает</span>
                            @elseif($order->status === \App\Models\Order::STATUS_CONFIRMED)
                                <span style="color: green;">Подтверждён</span>
                            @elseif($order->status === \App\Models\Order::STATUS_CANCELLED)
                                <span style="color: #c00;">Отменён</span>
                            @else
                                {{ $order->status }}
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">Открыть</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 1rem;">
            {{ $orders->links() }}
        </div>
    @endif
@endsection