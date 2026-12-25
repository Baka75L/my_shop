@extends('layouts.shop')

@section('title', 'Спасибо за заказ')

@section('content')
    <h1>Спасибо за заказ!</h1>

    <p>Ваш заказ <strong>№{{ $order->id }}</strong> принят.</p>
    <p>Напишите мне в лс в телеграмме с номером вашего заказа или скриншотом этой страницы, чтобы я мог собрать ваши товары.</p>

    <p style="margin-top: 1.5rem;">
        <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Вернуться в каталог</a>
    </p>
@endsection