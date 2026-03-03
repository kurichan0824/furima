<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MypageController extends Controller
{
    /**
     * マイページトップ（メニュー表示）
     * /mypage?page=buy|sell への対応も行う
     */
    public function index(Request $request)
    {
        if ($request->get('page') === 'buy') {
            return $this->purchased();
        }

        if ($request->get('page') === 'sell') {
            return $this->selling();
        }

        return view('mypage.index');
    }

    /**
     * プロフィール編集画面
     */
    public function profile()
    {
        $user = auth()->user();
        return view('mypage.profile', ['user' => $user]);
    }

    /**
     * プロフィール更新
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email,' . $user->id,
            'postal_code' => 'nullable|string|max:8|regex:/^\d{3}-\d{4}$/',
            'address'     => 'nullable|string|max:255',
            'building'    => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'postal_code.regex' => '郵便番号は123-4567の形式で入力してください。',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->postal_code = $validated['postal_code'] ?? null;
        $user->address = $validated['address'] ?? null;
        $user->building = $validated['building'] ?? null;

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            $user->profile_image = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->save();

        return redirect()->route('mypage.profile')->with('success', 'プロフィールを更新しました。');
    }

    /**
     * 出品した商品一覧
     */
    public function selling()
    {
        $items = auth()->user()->items()->with('condition')->orderByDesc('created_at')->get();
        return view('mypage.selling', ['items' => $items]);
    }

    /**
     * 購入した商品一覧
     */
    public function purchased()
    {
        $purchases = auth()->user()->purchases()->with('item')->orderByDesc('created_at')->get();
        return view('mypage.purchased', ['purchases' => $purchases]);
    }

    /**
     * いいねした商品一覧
     */
    public function liked()
    {
        $items = auth()->user()->likes()->with('item.condition')->orderByDesc('created_at')->get()->pluck('item')->filter();
        return view('mypage.liked', ['items' => $items]);
    }
}
