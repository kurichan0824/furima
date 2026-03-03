<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'coachtechフリマ')</title>
</head>
<body>
    <header style="background: #111827; color: white; padding: 12px 24px; margin-bottom: 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 24px;">
            {{-- ロゴ --}}
            <a href="{{ route('items.index') }}" style="display: flex; align-items: center; text-decoration: none;">
                <img src="{{ asset('assets/COACHTECHヘッダーロゴ.png') }}" alt="COACHTECHフリマ" style="height: 32px;">
            </a>

            {{-- 検索ボックス --}}
            <form action="{{ route('items.index') }}" method="GET" style="flex: 1; display: flex; align-items: center; background: white; border-radius: 999px; padding: 4px 8px;">
                @if(request('tab'))
                    <input type="hidden" name="tab" value="{{ request('tab') }}">
                @endif
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="商品名で検索"
                    style="flex: 1; border: none; outline: none; padding: 6px 10px; border-radius: 999px; font-size: 14px;"
                >
                <button type="submit" style="padding: 6px 16px; border-radius: 999px; border: none; background: #2563eb; color: white; cursor: pointer; font-size: 14px;">
                    検索
                </button>
            </form>

            {{-- ナビゲーション --}}
            <nav style="display: flex; align-items: center; gap: 16px; margin-left: 8px;">
                @auth
                    <a href="{{ route('items.create') }}" style="background: #2563eb; color: white; padding: 8px 16px; border-radius: 999px; text-decoration: none; font-size: 14px;">
                        出品
                    </a>
                    <a href="{{ route('items.index', ['tab' => 'mylist']) }}" style="color: #e5e7eb; text-decoration: none; font-size: 14px;">
                        マイリスト
                    </a>
                    <a href="{{ route('mypage.index') }}" style="color: #e5e7eb; text-decoration: none; font-size: 14px;">
                        マイページ
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="margin-left: 4px; background: transparent; border: none; color: #9ca3af; cursor: pointer; font-size: 14px;">
                            ログアウト
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" style="color: #e5e7eb; text-decoration: none; font-size: 14px;">
                        ログイン
                    </a>
                    <a href="{{ route('register') }}" style="background: #2563eb; color: white; padding: 8px 16px; border-radius: 999px; text-decoration: none; font-size: 14px;">
                        会員登録
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>