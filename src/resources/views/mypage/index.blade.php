@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <h1>マイページ</h1>

    <ul style="list-style: none; padding: 0;">
        <li style="margin-bottom: 12px;">
            <a href="{{ route('mypage.profile') }}" style="display: block; padding: 16px; border: 1px solid #ddd; text-decoration: none; color: #333;">プロフィール編集</a>
        </li>
        <li style="margin-bottom: 12px;">
            <a href="{{ route('mypage.selling') }}" style="display: block; padding: 16px; border: 1px solid #ddd; text-decoration: none; color: #333;">出品した商品</a>
        </li>
        <li style="margin-bottom: 12px;">
            <a href="{{ route('mypage.purchased') }}" style="display: block; padding: 16px; border: 1px solid #ddd; text-decoration: none; color: #333;">購入した商品</a>
        </li>
        <li style="margin-bottom: 12px;">
            <a href="{{ route('mypage.liked') }}" style="display: block; padding: 16px; border: 1px solid #ddd; text-decoration: none; color: #333;">いいねした商品</a>
        </li>
    </ul>
</div>
@endsection
