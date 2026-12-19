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
                        <img src="{{ $item->image }}"
                             alt="{{ $item->name }}"
                             class="card-image">
                    @else
                        <div class="card-image-placeholder">пока нет фото</div>
                    @endif

                    <div class="card-body">
                        <div class="card-title">{{ $item->name }}</div>
                        <div class="card-price">
                            {{ number_format($item->price, 2, ',', ' ') }} ₽
                        </div>
@if($item->amount > 0)
    <div class="card-stock">Осталось: {{ $item->amount }} шт.</div>
    <button type="button" class="card-btn">Купить</button>
@else
    <div class="card-stock" style="color: #c00;">Нет в наличии</div>
    <button type="button" class="card-btn card-btn-disabled" disabled>Купить</button>
@endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection