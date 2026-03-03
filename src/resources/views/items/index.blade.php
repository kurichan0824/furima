@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 1200px; margin: 0 auto;">
    <h1>商品一覧</h1>

    {{-- タブ切り替え（通常一覧 / マイリスト） --}}
    <div style="margin-bottom: 12px;">
        <a href="{{ route('items.index', ['q' => request('q')]) }}" style="margin-right: 16px; {{ request('tab') !== 'mylist' ? 'font-weight: bold;' : '' }}">すべて</a>
        @auth
            <a href="{{ route('items.index', ['tab' => 'mylist', 'q' => request('q'), 'category' => request('category')]) }}" style="{{ request('tab') === 'mylist' ? 'font-weight: bold;' : '' }}">マイリスト</a>
        @endauth
    </div>

    {{-- カテゴリ絞り込み --}}
    <div style="margin-bottom: 20px; padding: 12px; background: #f5f5f5; border-radius: 4px;">
        <span style="margin-right: 8px; font-weight: bold;">カテゴリ：</span>
        <a href="{{ route('items.index', ['tab' => request('tab'), 'q' => request('q')]) }}" style="margin-right: 12px; {{ !request('category') ? 'font-weight: bold;' : '' }}">すべて</a>
        @foreach($categories as $category)
            <a href="{{ route('items.index', ['tab' => request('tab'), 'category' => $category->id, 'q' => request('q')]) }}" style="margin-right: 12px; {{ request('category') == $category->id ? 'font-weight: bold;' : '' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    @forelse($items as $item)
        <div style="border: 1px solid #ddd; padding: 16px; margin-bottom: 16px; display: flex; gap: 16px;">
            <div>
                @if($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" style="width: 120px; height: 120px; object-fit: cover;">
                @else
                    <div style="width: 120px; height: 120px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999;">画像なし</div>
                @endif
            </div>
            <div style="flex: 1;">
                <h3 style="margin: 0 0 8px 0;">
                    <a href="{{ route('items.show', $item) }}">{{ $item->name }}</a>
                </h3>
                <p style="margin: 0 0 4px 0; color: #666;">{{ number_format($item->price) }}円</p>
                @if($item->condition)
                    <p style="margin: 0; font-size: 14px; color: #888;">{{ $item->condition->name }}</p>
                @endif
                @if($item->is_sold)
                    <span style="background: #e53e3e; color: white; padding: 2px 8px; font-size: 12px;">Sold</span>
                @endif
            </div>
        </div>
    @empty
        <p>商品がありません。</p>
    @endforelse
</div>
@endsection
