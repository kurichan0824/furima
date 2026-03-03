<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            'ファッション',
            '家電・スマホ・カメラ',
            'スポーツ・レジャー',
            'ハンドメイド',
            '本・音楽・ゲーム',
            'おもちゃ・ホビー・グッズ',
            'コスメ・香水・美容',
            'インテリア・住まい・暮らし',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
