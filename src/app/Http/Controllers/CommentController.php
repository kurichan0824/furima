<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * 商品にコメントを投稿する
     */
    public function store(Request $request, Item $item)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:255',
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'content' => $validated['content'],
        ]);

        return redirect()->back();
    }
}
