<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Like;

class LikeController extends Controller
{
    /**
     * いいねを付ける（ログインユーザーが対象商品にいいね）
     */
    public function store(Item $item)
    {
        $user = auth()->user();
        if ($item->likes()->where('user_id', $user->id)->exists()) {
            return redirect()->back();
        }
        Like::create(['user_id' => $user->id, 'item_id' => $item->id]);
        return redirect()->back();
    }

    /**
     * いいねを外す
     */
    public function destroy(Item $item)
    {
        $item->likes()->where('user_id', auth()->id())->delete();
        return redirect()->back();
    }
}
