@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <p style="margin-bottom: 16px;">
        <a href="{{ route('items.index') }}">← 一覧に戻る</a>
    </p>

    @if (session('error'))
        <p style="color: red; margin-bottom: 16px;">{{ session('error') }}</p>
    @endif

    <div style="border: 1px solid #ddd; padding: 24px;">
        <div style="margin-bottom: 20px;">
            @if($item->image_url)
                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" style="max-width: 100%; height: auto;">
            @else
                <div style="width: 100%; height: 300px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999;">画像なし</div>
            @endif
        </div>

        <h1 style="margin: 0 0 8px 0;">{{ $item->name }}</h1>
        <p style="margin: 0 0 16px 0; font-size: 24px; font-weight: bold;">{{ number_format($item->price) }}円</p>

        @if($item->brand)
            <p style="margin: 0 0 8px 0; color: #666;">ブランド：{{ $item->brand }}</p>
        @endif

        @if($item->condition)
            <p style="margin: 0 0 8px 0;">状態：{{ $item->condition->name }}</p>
        @endif

        @if($item->categories->isNotEmpty())
            <p style="margin: 0 0 8px 0;">
                カテゴリ：{{ $item->categories->pluck('name')->implode('、') }}
            </p>
        @endif

        <hr style="margin: 16px 0;">

        <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 14px; color: #4b5563;">いいね {{ $item->likes->count() }}</span>
            @auth
                @if($item->isLikedBy(auth()->id()))
                    <form action="{{ route('likes.destroy', $item) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: transparent; border: none; padding: 0; cursor: pointer;">
                            <img src="{{ asset('assets/ハートロゴ_ピンク.png') }}" alt="いいね解除" style="width: 24px; height: 24px;">
                        </button>
                    </form>
                @else
                    <form action="{{ route('likes.store', $item) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: transparent; border: none; padding: 0; cursor: pointer;">
                            <img src="{{ asset('assets/ハートロゴ_デフォルト.png') }}" alt="いいね" style="width: 24px; height: 24px;">
                        </button>
                    </form>
                @endif
            @else
                <span style="color: #888; font-size: 12px;">（いいねするにはログインしてください）</span>
            @endauth
        </div>

        <hr style="margin: 16px 0;">

        <h3 style="margin: 0 0 8px 0;">商品説明</h3>
        <p style="margin: 0; white-space: pre-wrap;">{{ $item->description }}</p>

        @if($item->is_sold)
            <p style="margin-top: 20px; color: #e53e3e; font-weight: bold;">売り切れました</p>
        @elseif(auth()->check() && auth()->id() === $item->user_id)
            <p style="margin-top: 20px; color: #666;">（自分の出品商品のため購入できません）</p>
        @else
            <p style="margin-top: 20px;">
                <a href="{{ route('purchases.create', $item) }}" style="display: inline-block; background: #3182ce; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px;">購入する</a>
            </p>
        @endif

        <hr style="margin: 24px 0;">

        <h3 style="margin: 0 0 12px 0;">コメント（{{ $item->comments->count() }}）</h3>
        @forelse($item->comments as $comment)
            <div style="border-bottom: 1px solid #eee; padding: 12px 0;">
                <p style="margin: 0 0 4px 0; font-weight: bold;">{{ $comment->user->name }}</p>
                <p style="margin: 0 0 4px 0;">{{ $comment->content }}</p>
                <p style="margin: 0; font-size: 12px; color: #888;">{{ $comment->created_at->format('Y/m/d H:i') }}</p>
            </div>
        @empty
            <p style="color: #888;">まだコメントはありません。</p>
        @endforelse

        @auth
            <div style="margin-top: 20px;">
                <form action="{{ route('comments.store', $item) }}" method="POST">
                    @csrf
                    <label for="content">コメントを書く</label><br>
                    <textarea name="content" id="content" rows="3" maxlength="255" style="width: 100%; padding: 8px; margin-top: 4px;" placeholder="255文字以内">{{ old('content') }}</textarea>
                    @error('content')
                        <p style="color: red; font-size: 14px; margin: 4px 0 0 0;">{{ $message }}</p>
                    @enderror
                    <button type="submit" style="margin-top: 8px; padding: 8px 16px; background: #3182ce; color: white; border: none; cursor: pointer;">投稿する</button>
                </form>
            </div>
        @else
            <p style="margin-top: 16px; color: #888;">コメントするにはログインしてください。</p>
        @endauth
    </div>
</div>
@endsection
