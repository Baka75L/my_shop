@extends('layouts.shop')

@section('title', 'Каталог')

@section('content')
    <h1>Каталог товаров</h1>

    @if($items->isEmpty())
        <p style="color: #999;">Товаров пока нет.</p>
    @else
        <div class="grid">
            @foreach($items as $item)
                <div class="card">
                    @if($item->image)
                        <img src="{{ $item->image }}" alt="{{ $item->name }}" class="card-image">
                    @else
                        <div class="card-image-placeholder">пока нет фото :(</div>
                    @endif

                    <div class="card-body">
                        <div class="card-title">{{ $item->name }}</div>
                        <div class="card-price">
                            @if($item->price == (int) $item->price)
                                {{ number_format($item->price, 0, ',', ' ') }} ₽
                            @else
                                {{ number_format($item->price, 2, ',', ' ') }} ₽
                            @endif
                        </div>
                        @if($item->amount > 0)
                            <div class="card-stock">Осталось: {{ $item->amount }} шт.</div>
                            <form action="{{ route('cart.add', $item) }}" method="POST" data-cart-form style="margin-top: auto;">
                                @csrf
                                <button type="submit" class="card-btn" style="width: 100%;">В корзину</button>
                            </form>
                        @else
                            <div class="card-stock" style="color: #c00;">Нет в наличии</div>
                            <button type="button" class="card-btn card-btn-disabled" disabled style="width: 100%;">В корзину</button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection