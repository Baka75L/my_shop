@extends('layouts.app')

@section('title', 'Новый товар')

@section('content')
    <h1>Новый товар</h1>

    <form action="{{ route('items.store') }}" method="POST">
        @csrf
        @include('items._form')

        <div class="actions">
            <button class="btn">Сохранить</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
@endsection