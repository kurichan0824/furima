<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Condition;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $tab = $request->get('tab');
        $keyword = $request->get('q');
        $selectedCategoryId = $request->get('category');

        if ($tab === 'mylist') {
            if (!auth()->check()) {
                $items = collect();
            } else {
                $query = Item::query()
                    ->with('condition')
                    ->whereHas('likes', function ($q) {
                        $q->where('user_id', auth()->id());
                    });

                if ($selectedCategoryId) {
                    $query->whereHas('categories', function ($q) use ($selectedCategoryId) {
                        $q->where('categories.id', $selectedCategoryId);
                    });
                }

                if ($keyword) {
                    $query->where('name', 'like', '%' . $keyword . '%');
                }

                $items = $query->orderByDesc('created_at')->get();
            }
        } else {
            $query = Item::query()->with('condition');

            if (auth()->check()) {
                $query->where('user_id', '!=', auth()->id());
            }

            if ($selectedCategoryId) {
                $query->whereHas('categories', function ($q) use ($selectedCategoryId) {
                    $q->where('categories.id', $selectedCategoryId);
                });
            }

            if ($keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            }

            $items = $query->orderByDesc('created_at')->get();
        }

        return view('items.index', [
            'items' => $items,
            'categories' => $categories,
            'selectedCategoryId' => $selectedCategoryId,
            'tab' => $tab,
            'keyword' => $keyword,
        ]);
    }

    public function show(Item $item)
    {
        $item->load(['comments.user']);
        return view('items.show', ['item' => $item]);
    }

    public function create()
    {
        $conditions = Condition::all();
        $categories = Category::all();
        return view('items.create', compact('conditions', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'brand'        => 'nullable|string|max:255',
            'description'  => 'required|string',
            'price'        => 'required|integer|min:1',
            'condition_id' => 'required|exists:conditions,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'image'        => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $path = $request->file('image')->store('items', 'public');

        $item = $request->user()->items()->create([
            'name'         => $validated['name'],
            'brand'        => $validated['brand'],
            'description'  => $validated['description'],
            'price'        => $validated['price'],
            'condition_id' => $validated['condition_id'],
            'image'        => $path,
        ]);

        if (!empty($validated['category_ids'])) {
            $item->categories()->attach($validated['category_ids']);
        }

        return redirect()->route('items.show', $item);
    }
}
