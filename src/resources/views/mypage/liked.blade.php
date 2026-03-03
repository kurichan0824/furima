@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 1000px; margin: 0 auto;">
    <h1>いいねした商品</h1>
    <p style="margin-bottom: 16px;"><a href="{{ route('mypage.index') }}">← マイページに戻る</a></p>

    @forelse($items as $item)
        <div style="border: 1px solid #ddd; padding: 16px; margin-bottom: 16px; display: flex; gap: 16px;">
            <div>
                @if($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" style="width: 80px; height: 80px; object-fit: cover;">
                @else
                    <div style="width: 80px; height: 80px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999; font-size: 12px;">画像なし</div>
                @endif
            </div>
            <div style="flex: 1;">
                <h3 style="margin: 0 0 8px 0;"><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></h3>
                <p style="margin: 0 0 4px 0;">{{ number_format($item->price) }}円</p>
                @if($item->condition)
                    <p style="margin: 0; font-size: 14px; color: #888;">{{ $item->condition->name }}</p>
                @endif
                @if($item->is_sold)
                    <span style="background: #e53e3e; color: white; padding: 2px 8px; font-size: 12px;">Sold</span>
                @endif
            </div>
        </div>
    @empty
        <p>いいねした商品はありません。</p>
    @endforelse
</div>
@endsection
