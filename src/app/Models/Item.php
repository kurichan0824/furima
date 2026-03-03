<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'condition_id',
        'name',
        'brand',
        'description',
        'price',
        'image',
        'is_sold',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_sold' => 'boolean',
    ];

    /**
     * 出品者
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 商品の状態
     */
    public function condition()
    {
        return $this->belongsTo(Condition::class);
    }

    /**
     * 関連カテゴリ（多対多）
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'item_category');
    }

    /**
     * いいねしたユーザー
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * コメント一覧
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * 購入情報（1商品につき1購入）
     */
    public function purchase()
    {
        return $this->hasOne(Purchase::class);
    }

    /**
     * 画像のフルURL（ストレージ or 外部URL）
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }

    /**
     * 指定ユーザーがいいねしているか
     */
    public function isLikedBy(?int $userId): bool
    {
        if ($userId === null) {
            return false;
        }
        return $this->likes()->where('user_id', $userId)->exists();
    }
}
