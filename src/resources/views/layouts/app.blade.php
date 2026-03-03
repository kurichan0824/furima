<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'coachtechフリマ')</title>
</head>
<body>
    <header style="background: #3182ce; color: white; padding: 16px 24px; margin-bottom: 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <a href="{{ route('items.index') }}" style="color: white; text-decoration: none; font-size: 20px; font-weight: bold;">
                coachtechフリマ
            </a>
            <div style="display: flex; align-items: center; gap: 16px;">
                {{-- 商品名検索 --}}
                <form action="{{ route('items.index') }}" method="GET" style="display: flex; align-items: center; gap: 4px;">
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
                        style="padding: 4px 8px; border-radius: 4px; border: none; min-width: 180px;"
                    >
                    <button type="submit" style="padding: 4px 8px; border-radius: 4px; border: none; background: #2c5282; color: white; cursor: pointer;">
                        検索
                    </button>
                </form>

                <nav>
                    @auth
                        <a href="{{ route('items.create') }}" style="color: white; margin-left: 16px;">出品</a>
                        <a href="{{ route('items.index', ['tab' => 'mylist']) }}" style="color: white; margin-left: 16px;">マイリスト</a>
                        <a href="{{ route('mypage.index') }}" style="color: white; margin-left: 16px;">マイページ</a>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline; margin-left: 16px;">
                            @csrf
                            <button type="submit" style="background: transparent; border: none; color: white; cursor: pointer;">ログアウト</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" style="color: white; margin-left: 16px;">ログイン</a>
                        <a href="{{ route('register') }}" style="color: white; margin-left: 16px;">会員登録</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>