@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 600px; margin: 0 auto;">
    <h1>商品を出品する</h1>

    @if ($errors->any())
        <ul style="color: red; margin-bottom: 16px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 16px;">
            <label for="name">商品名 <span style="color: red;">必須</span></label><br>
            <input type="text" name="name" id="name" value="{{ old('name') }}" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="brand">ブランド（任意）</label><br>
            <input type="text" name="brand" id="brand" value="{{ old('brand') }}" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="description">商品説明 <span style="color: red;">必須</span></label><br>
            <textarea name="description" id="description" rows="5" style="width: 100%; padding: 8px;">{{ old('description') }}</textarea>
        </div>

        <div style="margin-bottom: 16px;">
            <label for="price">価格（円） <span style="color: red;">必須</span></label><br>
            <input type="number" name="price" id="price" value="{{ old('price') }}" min="1" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="image">商品画像 <span style="color: red;">必須</span></label><br>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="condition_id">商品の状態 <span style="color: red;">必須</span></label><br>
            <select name="condition_id" id="condition_id" style="width: 100%; padding: 8px;">
                <option value="">選択してください</option>
                @foreach($conditions as $condition)
                    <option value="{{ $condition->id }}" {{ old('condition_id') == $condition->id ? 'selected' : '' }}>
                        {{ $condition->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 16px;">
            <label>カテゴリ（任意・複数可）</label><br>
            @foreach($categories as $category)
                <label style="margin-right: 12px;">
                    <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                        {{ in_array($category->id, old('category_ids', [])) ? 'checked' : '' }}>
                    {{ $category->name }}
                </label>
            @endforeach
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" style="padding: 12px 24px; background: #3182ce; color: white; border: none; cursor: pointer;">
                出品する
            </button>
            <a href="{{ route('items.index') }}" style="margin-left: 16px;">キャンセル</a>
        </div>
    </form>
</div>
@endsection
