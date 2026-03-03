@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 600px; margin: 0 auto;">
    <h1>購入確認</h1>

    @if (session('error'))
        <p style="color: red; margin-bottom: 16px;">{{ session('error') }}</p>
    @endif

    {{-- 商品サマリー --}}
    <div style="border: 1px solid #ddd; padding: 16px; margin-bottom: 24px;">
        <h3 style="margin: 0 0 12px 0;">購入する商品</h3>
        @if($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" style="width: 80px; height: 80px; object-fit: cover; margin-bottom: 8px;">
        @endif
        <p style="margin: 0 0 4px 0; font-weight: bold;">{{ $item->name }}</p>
        <p style="margin: 0; font-size: 18px;">{{ number_format($item->price) }}円</p>
    </div>

    <form action="{{ route('purchases.store', $item) }}" method="POST">
        @csrf

        <div style="margin-bottom: 16px;">
            <label>支払い方法 <span style="color: red;">必須</span></label><br>
            <label style="margin-right: 16px;">
                <input type="radio" name="payment_method" value="convenience" {{ old('payment_method') === 'convenience' ? 'checked' : '' }}>
                コンビニ払い
            </label>
            <label>
                <input type="radio" name="payment_method" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }}>
                カード払い
            </label>
            @error('payment_method')
                <p style="color: red; font-size: 14px; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label for="postal_code">郵便番号 <span style="color: red;">必須</span>（例：123-4567）</label><br>
            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $postal_code) }}" placeholder="123-4567" style="width: 100%; padding: 8px;">
            @error('postal_code')
                <p style="color: red; font-size: 14px; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label for="address">住所 <span style="color: red;">必須</span></label><br>
            <input type="text" name="address" id="address" value="{{ old('address', $address) }}" style="width: 100%; padding: 8px;">
            @error('address')
                <p style="color: red; font-size: 14px; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label for="building">建物名（任意）</label><br>
            <input type="text" name="building" id="building" value="{{ old('building', $building) }}" style="width: 100%; padding: 8px;">
            @error('building')
                <p style="color: red; font-size: 14px; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
            <p style="margin: 8px 0 0 0;">
                <a href="{{ route('purchases.address.edit', $item) }}">送付先住所を変更する</a>
            </p>
        </div>

        <div style="margin-top: 24px;">
            <p style="margin-bottom: 12px; font-size: 14px; color: #555;">
                「購入する」を押すと、選択した支払い方法で Stripe の決済画面に移動します。
            </p>
            <button type="submit" style="padding: 12px 24px; background: #3182ce; color: white; border: none; cursor: pointer;">
                購入する
            </button>
            <a href="{{ route('items.show', $item) }}" style="margin-left: 16px;">キャンセル</a>
        </div>
    </form>
</div>
@endsection
