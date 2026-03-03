@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 600px; margin: 0 auto;">
    <h1>プロフィール編集</h1>

    @if (session('success'))
        <p style="color: green; margin-bottom: 16px;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red; margin-bottom: 16px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('mypage.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 16px;">
            <label for="name">名前 <span style="color: red;">必須</span></label><br>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="email">メールアドレス <span style="color: red;">必須</span></label><br>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="profile_image">プロフィール画像（任意）</label><br>
            @if($user->profile_image)
                <p style="margin: 0 0 8px 0;"><img src="{{ asset('storage/' . $user->profile_image) }}" alt="プロフィール" style="width: 80px; height: 80px; object-fit: cover;"></p>
            @endif
            <input type="file" name="profile_image" id="profile_image" accept="image/*">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="postal_code">郵便番号（任意・例：123-4567）</label><br>
            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $user->postal_code) }}" placeholder="123-4567" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="address">住所（任意）</label><br>
            <input type="text" name="address" id="address" value="{{ old('address', $user->address) }}" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="building">建物名（任意）</label><br>
            <input type="text" name="building" id="building" value="{{ old('building', $user->building) }}" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" style="padding: 12px 24px; background: #3182ce; color: white; border: none; cursor: pointer;">更新する</button>
            <a href="{{ route('mypage.index') }}" style="margin-left: 16px;">マイページに戻る</a>
        </div>
    </form>
</div>
@endsection
