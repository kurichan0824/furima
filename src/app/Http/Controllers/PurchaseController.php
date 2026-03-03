<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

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

        
        session([
            $this->purchaseSessionKey($item) => [
                'payment_method' => $validated['payment_method'],
                'postal_code'    => $validated['postal_code'],
                'address'        => $validated['address'],
                'building'       => $validated['building'] ?? null,
            ],
        ]);

        // Stripe Checkout セッションを作成
        Stripe::setApiKey(config('services.stripe.secret'));

        $paymentMethodTypes = $validated['payment_method'] === 'card'
            ? ['card']
            : ['konbini'];

        $session = StripeSession::create([
            'payment_method_types' => $paymentMethodTypes,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'jpy',
                    'product_data' => [
                        'name' => $item->name,
                    ],
                    'unit_amount' => $item->price,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('purchases.complete', $item) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('purchases.create', $item),
        ]);

        return redirect($session->url);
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
     * Stripe 決済成功後に呼ばれ、購入を確定する
     */
    public function complete(Request $request, Item $item)
    {
        if ($item->user_id === auth()->id()) {
            return redirect()->route('items.show', $item)->with('error', '自分の出品商品は購入できません。');
        }
        if ($item->is_sold) {
            return redirect()->route('items.show', $item)->with('error', 'この商品は売り切れです。');
        }

        $data = session($this->purchaseSessionKey($item));

        if (!$data) {
            return redirect()->route('purchases.create', $item)->with('error', '購入情報が見つかりませんでした。もう一度やり直してください。');
        }

        Purchase::create([
            'user_id'        => auth()->id(),
            'item_id'        => $item->id,
            'payment_method' => $data['payment_method'],
            'postal_code'    => $data['postal_code'],
            'address'        => $data['address'],
            'building'       => $data['building'] ?? null,
        ]);

        $item->update(['is_sold' => true]);

        session()->forget($this->addressSessionKey($item));
        session()->forget($this->purchaseSessionKey($item));

        return view('purchases.complete');
    }

    /**
     * 住所情報をセッションに保存する際のキー
     */
    protected function addressSessionKey(Item $item): string
    {
        return 'purchase_address_item_' . $item->id;
    }

    /**
     * 決済に使用する購入情報をセッションに保存する際のキー
     */
    protected function purchaseSessionKey(Item $item): string
    {
        return 'purchase_data_item_' . $item->id;
    }
}
