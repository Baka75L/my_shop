@extends('layouts.shop')

@section('title', 'Корзина')

@section('content')
    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <h1>Корзина</h1>

    @if($items->isEmpty())
        <p style="color: #999;">Корзина пуста. <a href="{{ route('catalog.index') }}">Перейти в каталог</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr data-row="{{ $item['item']->id }}">
                        <td>{{ $item['item']->name }}</td>
                        <td>{{ number_format($item['item']->price, 2, ',', ' ') }} ₽</td>
                        <td>
                            <form action="{{ route('cart.update', $item['item']) }}" method="POST" data-cart-update
                                style="display: flex; gap: 6px; align-items: center;">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="amount" value="{{ $item['amount'] }}" min="0"
                                    max="{{ $item['item']->amount }}" style="width: 70px; padding: 4px;">
                                <button type="submit" class="btn btn-secondary" style="padding: 4px 8px; font-size: 13px;">
                                    Обновить
                                </button>
                            </form>
                        </td>
                        <td class="line-total">{{ number_format($item['total'], 2, ',', ' ') }} ₽</td>
                        <td>
                            <form action="{{ route('cart.remove', $item['item']) }}" method="POST" data-cart-remove>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 13px;">
                                    Удалить
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" style="text-align: right;">Итого:</th>
                    <th class="cart-total">{{ number_format($total, 2, ',', ' ') }} ₽</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>

        <hr style="margin: 2rem 0;">

        <h2>Оформление заказа</h2>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="field">
                <label>Имя (необязательно)</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}">
                @error('customer_name')
                <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Ваш телеграм (необязательно)</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}">
                @error('customer_phone')
                <div class="error">{{ $message }}</div> @enderror
            </div>

            <!-- <div class="field">
                <label>Email</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}">
                @error('customer_email')
                <div class="error">{{ $message }}</div> @enderror
            </div> -->

            <div class="field">
                <label>Комментарий (необязательно)</label>
                <textarea name="note" rows="3">{{ old('note') }}</textarea>
                @error('note')
                <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Оформить заказ</button>
        </form>

        <p style="margin-top: 1rem;">
            <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Продолжить покупки</a>
        </p>
    @endif
@endsection