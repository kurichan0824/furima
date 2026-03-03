<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    /**
     * 購入確認画面を表示する
     * 自分の出品商品・売り切れは購入不可
     */
    public function create(Item $item)
    {
        if ($item->user_id === auth()->id()) {
            return redirect()->route('items.show', $item)->with('error', '自分の出品商品は購入できません。');
        }
        if ($item->is_sold) {
            return redirect()->route('items.show', $item)->with('error', 'この商品は売り切れです。');
        }

        $user = auth()->user();

        // 送付先住所はセッションに保存されたものがあればそれを優先し、なければプロフィールの住所を初期値とする
        $addressData = session($this->addressSessionKey($item), [
            'postal_code' => $user->postal_code,
            'address'     => $user->address,
            'building'    => $user->building,
        ]);

        return view('purchases.create', [
            'item'        => $item,
            'postal_code' => $addressData['postal_code'] ?? null,
            'address'     => $addressData['address'] ?? null,
            'building'    => $addressData['building'] ?? null,
        ]);
    }

    /**
     * 購入を確定する
     * 住所・支払い方法を保存し、商品を売り切れにする
     */
    public function store(Request $request, Item $item)
    {
        if ($item->user_id === auth()->id()) {
            return redirect()->route('items.show', $item)->with('error', '自分の出品商品は購入できません。');
        }
        if ($item->is_sold) {
            return redirect()->route('items.show', $item)->with('error', 'この商品は売り切れです。');
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:convenience,card',
            'postal_code'   => 'required|string|regex:/^\d{3}-\d{4}$/',
            'address'       => 'required|string|max:255',
            'building'      => 'nullable|string|max:255',
        ], [
            'postal_code.regex' => '郵便番号は123-4567の形式で入力してください。',
        ]);

        Purchase::create([
            'user_id'        => auth()->id(),
            'item_id'        => $item->id,
            'payment_method' => $validated['payment_method'],
            'postal_code'    => $validated['postal_code'],
            'address'        => $validated['address'],
            'building'       => $validated['building'] ?? null,
        ]);

        $item->update(['is_sold' => true]);

        // 使い終わった住所情報はセッションから削除
        session()->forget($this->addressSessionKey($item));

        return redirect()->route('items.index')->with('success', '購入が完了しました。');
    }

    /**
     * 送付先住所変更画面を表示する
     */
    public function editAddress(Item $item)
    {
        if ($item->user_id === auth()->id()) {
            return redirect()->route('items.show', $item)->with('error', '自分の出品商品は購入できません。');
        }
        if ($item->is_sold) {
            return redirect()->route('items.show', $item)->with('error', 'この商品は売り切れです。');
        }

        $user = auth()->user();
        $addressData = session($this->addressSessionKey($item), [
            'postal_code' => $user->postal_code,
            'address'     => $user->address,
            'building'    => $user->building,
        ]);

        return view('purchases.address', [
            'item'        => $item,
            'postal_code' => $addressData['postal_code'] ?? null,
            'address'     => $addressData['address'] ?? null,
            'building'    => $addressData['building'] ?? null,
        ]);
    }

    /**
     * 送付先住所を一時的に保存し、購入画面に反映させる
     */
    public function updateAddress(Request $request, Item $item)
    {
        $validated = $request->validate([
            'postal_code' => 'required|string|regex:/^\d{3}-\d{4}$/',
            'address'     => 'required|string|max:255',
            'building'    => 'nullable|string|max:255',
        ], [
            'postal_code.regex' => '郵便番号は123-4567の形式で入力してください。',
        ]);

        session([
            $this->addressSessionKey($item) => [
                'postal_code' => $validated['postal_code'],
                'address'     => $validated['address'],
                'building'    => $validated['building'] ?? null,
            ],
        ]);

        return redirect()->route('purchases.create', $item);
    }

    /**
     * 住所情報をセッションに保存する際のキー
     */
    protected function addressSessionKey(Item $item): string
    {
        return 'purchase_address_item_' . $item->id;
    }
}
