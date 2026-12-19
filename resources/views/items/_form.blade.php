@php
    $isEdit = isset($item);
@endphp

<div class="field">
    <label>Название:</label>
    <input type="text" name="name"
           value="{{ old('name', $isEdit ? $item->name : '') }}">
    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label>Описание:</label>
    <textarea name="description" rows="4">{{ old('description', $isEdit ? $item->description : '') }}</textarea>
    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label>Закупочная цена:</label>
    <input type="number" step="0.01" name="purchase_price"
           value="{{ old('purchase_price', $isEdit ? $item->purchase_price : '') }}">
    @error('purchase_price')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label>Продажная цена:</label>
    <input type="number" step="0.01" name="price"
           value="{{ old('price', $isEdit ? $item->price : '') }}">
    @error('price')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label>Остаток на складе:</label>
    <input type="number" name="amount"
           value="{{ old('amount', $isEdit ? $item->amount : 0) }}">
    @error('amount')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label>Ссылка на изображение:</label>
    <input type="url" name="image"
           placeholder="https://example.com/image.jpg"
           value="{{ old('image_url', $isEdit ? $item->image : '') }}">
    @error('image')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label>Категории:</label>
    <input type="number" name="category_id"
           value="{{ old('category_id', $isEdit ? $item->category_id : 0) }}">
    @error('category_id')
        <div class="error">{{ $message }}</div>
    @enderror
</div>