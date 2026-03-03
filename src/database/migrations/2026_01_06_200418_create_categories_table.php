<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * ■ categoriesテーブル（カテゴリ）
     * 商品のカテゴリを管理するテーブル
     * 例：「ファッション」「家電」「インテリア」「レディース」「メンズ」など
     *
     * 1つの商品は複数のカテゴリを持てる（多対多の関係）
     * → item_categoryテーブル（中間テーブル）で管理
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                    // 主キー（自動採番）
            $table->string('name');          // カテゴリ名（例：ファッション）
            $table->timestamps();            // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
