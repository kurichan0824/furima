@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 600px; margin: 0 auto;">
    <h1>送付先住所の変更</h1>

    @if ($errors->any())
        <ul style="color: red; margin-bottom: 16px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('purchases.address.update', $item) }}" method="POST">
        @csrf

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
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" style="padding: 12px 24px; background: #3182ce; color: white; border: none; cursor: pointer;">
                住所を保存して購入画面に戻る
            </button>
            <a href="{{ route('purchases.create', $item) }}" style="margin-left: 16px;">購入画面に戻る</a>
        </div>
    </form>
</div>
@endsection

