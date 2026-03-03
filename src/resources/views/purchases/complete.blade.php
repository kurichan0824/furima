@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 600px; margin: 0 auto; text-align: center;">
    <h1>購入が完了しました</h1>
    <p style="margin: 24px 0;">ご購入ありがとうございます。</p>
    <p>
        <a href="{{ route('items.index') }}" style="display: inline-block; background: #3182ce; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px;">商品一覧へ戻る</a>
    </p>
</div>
@endsection
