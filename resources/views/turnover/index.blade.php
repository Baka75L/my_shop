@extends('layouts.app')

@section('title', 'Оборот')

@section('content')
    <h1>Оборот магазина</h1>

    <h2>Общие итоги</h2>

    <table>
        <tr>
            <th>Потрачено на закупки</th>
            <td>{{ number_format($totalSpent, 2, ',', ' ') }} ₽</td>
            <th>Выручка от продаж</th>
            <td>{{ number_format($totalRevenue, 2, ',', ' ') }} ₽</td>
        </tr>
        <tr>
            <th>Себестоимость проданного</th>
            <td>{{ number_format($totalCost, 2, ',', ' ') }} ₽</td>
            <th>Чистая прибыль</th>
            <td style="color: {{ $totalProfit >= 0 ? 'green' : 'red' }}; font-weight: bold;">
                {{ number_format($totalProfit, 2, ',', ' ') }} ₽
            </td>
        </tr>
    </table>

    <p style="color: #666; margin-top: 0.5rem; font-size: 0.9em;">
 
    </p>

    <h2 style="margin-top: 2rem;">Ожидаемые показатели</h2>

    <p style="color: #666; font-size: 0.9em; margin-top: 0;">
        Если продать всё, что сейчас есть на складе, по текущим ценам:
    </p>

    <table>
        <tr>
            <th>Ожидаемая выручка</th>
            <td>{{ number_format($expectedRevenue, 2, ',', ' ') }} ₽</td>
            <th>Ожидаемая прибыль</th>
            <td style="color: {{ $expectedProfit >= 0 ? 'green' : 'red' }}; font-weight: bold;">
                {{ number_format($expectedProfit, 2, ',', ' ') }} ₽
            </td>
        </tr>
    </table>


    <hr style="margin: 2rem 0;">

    <h2>Разбивка по товарам</h2>

    @if($items->isEmpty())
        <p style="color: #999;">Товаров ещё нет.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Закуплено</th>
                    <th>Продано</th>
                    <th>Потрачено</th>
                    <th>Выручка</th>
                    <th>Прибыль</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>
                            <a href="{{ route('items.show', $item) }}">{{ $item->name }}</a>
                        </td>
                        <td>{{ $item->total_received ?? 0 }} шт.</td>
                        <td>{{ $item->total_sold ?? 0 }} шт.</td>
                        <td>{{ number_format($item->total_spent ?? 0, 2, ',', ' ') }} ₽</td>
                        <td>{{ number_format($item->total_revenue ?? 0, 2, ',', ' ') }} ₽</td>
                        <td style="color: {{ ($item->total_profit ?? 0) >= 0 ? 'green' : 'red' }};">
                            {{ number_format($item->total_profit ?? 0, 2, ',', ' ') }} ₽
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection