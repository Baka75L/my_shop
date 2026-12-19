@extends('layouts.app')

@section('title', 'Редактирование: ' . $item->name)

@section('content')
    <h1>Редактирование: {{ $item->name }}</h1>

    <form action="{{ route('items.update', $item) }}" method="POST">
        @csrf
        @method('PUT')
        @include('items._form', ['item' => $item])

        <div class="actions">
            <button class="btn">Обновить</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
@endsection