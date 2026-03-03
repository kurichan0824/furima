<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemCategoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * ■ item_categoryテーブル（中間テーブル）
     * 商品とカテゴリの「多対多」の関係を管理するテーブル
     *
     * 多対多とは？
     * - 1つの商品は複数のカテゴリを持てる（例：腕時計 → ファッション、メンズ、アクセサリー）
     * - 1つのカテゴリには複数の商品が属する（例：ファッション → 腕時計、バッグ、靴）
     *
     * この関係を表現するために「中間テーブル」が必要
     *
     * @return void
     */
    public function up()
    {
        Schema::create('item_category', function (Blueprint $table) {
            $table->id();                                      // 主キー
            $table->foreignId('item_id')                       // 商品ID
                  ->constrained()                              // itemsテーブルと外部キー制約
                  ->onDelete('cascade');                       // 商品削除時にこのレコードも削除
            $table->foreignId('category_id')                   // カテゴリID
                  ->constrained()                              // categoriesテーブルと外部キー制約
                  ->onDelete('cascade');                       // カテゴリ削除時にこのレコードも削除
            $table->timestamps();                              // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('item_category');
    }
}
