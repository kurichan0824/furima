<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Condition;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 出品者となるユーザーを用意（なければサンプルユーザーを作成）
        $user = User::first();

        if (!$user) {
            $user = User::create([
                'name' => 'サンプルユーザー',
                'email' => 'sample@example.com',
                'password' => Hash::make('password123'),
                'postal_code' => '123-4567',
                'address' => '東京都テスト区テスト町1-1-1',
                'building' => 'テストビル101',
            ]);
        }

        $conditions = Condition::all()->keyBy('name');
        $categories = Category::all()->keyBy('name');

        $imageUrls = [
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Armani+Mens+Clock.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/HDD+Hard+Disk.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/iLoveIMG+d.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Leather+Shoes+Product+Photo.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Living+Room+Laptop.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Music+Mic+4632231.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Purse+fashion+pocket.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Tumbler+souvenir.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/Waitress+with+Coffee+Grinder.jpg',
            'https://coachtech-matter.s3.ap-northeast-1.amazonaws.com/image/%E5%A4%96%E5%87%BA%E3%83%A1%E3%82%A4%E3%82%AF%E3%82%A2%E3%83%83%E3%83%95%E3%82%9A%E3%82%BB%E3%83%83%E3%83%88.jpg',
        ];

        $items = [
            [
                'name' => '腕時計',
                'brand' => 'Rolex',
                'description' => 'スタイリッシュなデザインのメンズ腕時計です。',
                'price' => 15000,
                'condition' => '目立った傷や汚れなし',
                'categories' => ['ファッション'],
            ],
            [
                'name' => '冷蔵庫',
                'brand' => '日立',
                'description' => '大容量で省エネ性能の高い冷蔵庫です。',
                'price' => 50000,
                'condition' => 'やや傷や汚れあり',
                'categories' => ['家電・スマホ・カメラ'],
            ],
            [
                'name' => '炊飯器',
                'brand' => '象印',
                'description' => 'ふっくら美味しく炊ける高機能炊飯器です。',
                'price' => 12000,
                'condition' => '目立った傷や汚れなし',
                'categories' => ['家電・スマホ・カメラ'],
            ],
            [
                'name' => 'ノートPC',
                'brand' => 'Dell',
                'description' => '在宅ワークにも最適なノートパソコンです。',
                'price' => 80000,
                'condition' => '未使用に近い',
                'categories' => ['家電・スマホ・カメラ'],
            ],
            [
                'name' => 'ランニングシューズ',
                'brand' => 'Nike',
                'description' => '軽量でクッション性の高いランニングシューズです。',
                'price' => 9000,
                'condition' => '目立った傷や汚れなし',
                'categories' => ['スポーツ・レジャー', 'ファッション'],
            ],
            [
                'name' => 'コーヒーメーカー',
                'brand' => 'DeLonghi',
                'description' => '自宅で本格的なコーヒーが楽しめるコーヒーメーカーです。',
                'price' => 15000,
                'condition' => 'やや傷や汚れあり',
                'categories' => ['インテリア・住まい・暮らし'],
            ],
            [
                'name' => 'ハンドメイドアクセサリー',
                'brand' => 'オリジナル',
                'description' => '一点物のハンドメイドアクセサリーです。',
                'price' => 3000,
                'condition' => '新品',
                'categories' => ['ハンドメイド', 'ファッション'],
            ],
            [
                'name' => 'ゲームソフト',
                'brand' => 'Nintendo',
                'description' => '人気シリーズのゲームソフトです。',
                'price' => 6000,
                'condition' => '目立った傷や汚れなし',
                'categories' => ['本・音楽・ゲーム'],
            ],
            [
                'name' => 'フィギュア',
                'brand' => 'BANDAI',
                'description' => 'コレクション向けのフィギュアです。',
                'price' => 4500,
                'condition' => '未使用に近い',
                'categories' => ['おもちゃ・ホビー・グッズ'],
            ],
            [
                'name' => 'メイクセット',
                'brand' => 'Shu Uemura',
                'description' => '普段使いに便利なコスメセットです。',
                'price' => 7000,
                'condition' => '新品',
                'categories' => ['コスメ・香水・美容'],
            ],
        ];

        foreach ($items as $index => $data) {
            $condition = $conditions[$data['condition']] ?? $conditions->first();

            if (!$condition) {
                continue;
            }

            $item = Item::create([
                'user_id' => $user->id,
                'condition_id' => $condition->id,
                'name' => $data['name'],
                'brand' => $data['brand'],
                'description' => $data['description'],
                'price' => $data['price'],
                'image' => $imageUrls[$index] ?? $imageUrls[0],
                'is_sold' => false,
            ]);

            $categoryIds = $categories->whereIn('name', $data['categories'])->pluck('id')->all();

            if (!empty($categoryIds)) {
                $item->categories()->attach($categoryIds);
            }
        }
    }
}

