@extends('layouts.app')

@section('title', 'Товары')

@section('content')
    <h1>Товары</h1>

    <p><a href="{{ route('items.create') }}" class="btn">+ Добавить товар</a></p>

    @if($items->isEmpty())
        <p>Пока товаров нет.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>#</th>
                    <th>Название</th>
                    <th>Закупка</th>
                    <th>Продажа</th>
                    <th>Остаток</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                            <td>@if($item->image)
                           <img src="{{ $item->image }}"
                             alt="{{ $item->name }}"
                  style="width: 48px; height: 48px; object-fit: cover; border-radius: 4px;">
                   @else
                              <div style="width: 48px; height: 48px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #999;">
                                      нет
                                           </div>
                                    @endif </td>
                        <td>{{ $item->id }}</td>
                        <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                        <td>{{ number_format($item->purchase_price, 2, ',', ' ') }} ₽</td>
                        <td>{{ number_format($item->price, 2, ',', ' ') }} ₽</td>
                        <td>{{ $item->amount }}</td>
                        <td>
                            <form action="{{ route('items.destroy', $item) }}"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Удалить товар?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">Удалить</button>
                            </form>
                            <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary">Изменить</a>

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
                             <input type="number" step="0.01" name="purchase_price" width="100px"
                                    value="{{ old('purchase_price', $item->purchase_price) }}">
                             @error('purchase_price')
                             <div class="error">{{ $message }}</div>
                             @enderror
                            </div>
                            <button class="btn">Оформить поступление</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif
@endsection