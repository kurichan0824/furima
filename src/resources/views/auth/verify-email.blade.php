@extends('layouts.app')

@section('content')
    <h1>メール認証のお願い</h1>

    <p>登録したメールアドレス宛に認証用のメールを送信しました。</p>
    <p>以下の「認証はこちらから」ボタンを押下し、メール認証サイトで認証を完了してください。</p>

    @if (session('status') == 'verification-link-sent')
        <p>認証メールを再送しました。メールボックスを確認してください。</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">
            認証はこちらから
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" style="margin-top: 16px;">
        @csrf
        <button type="submit">
            ログアウトする
        </button>
    </form>
@endsection

