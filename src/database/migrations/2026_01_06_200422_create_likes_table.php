<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLikesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * ■ likesテーブル（いいね）
     * ユーザーが商品に「いいね」した情報を管理するテーブル
     *
     * リレーション（関係）:
     * - user_id: いいねしたユーザー
     * - item_id: いいねされた商品
     *
     * ユニーク制約: 同じユーザーが同じ商品に2回いいねできないように
     *
     * @return void
     */
    public function up()
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();                                      // 主キー
            $table->foreignId('user_id')                       // いいねしたユーザーID
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('item_id')                       // いいねされた商品ID
                  ->constrained()
                  ->onDelete('cascade');
            $table->timestamps();                              // created_at, updated_at

            // 同じユーザーが同じ商品に複数回いいねできないように
            $table->unique(['user_id', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('likes');
    }
}
