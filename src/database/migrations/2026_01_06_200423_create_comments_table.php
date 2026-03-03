<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * ■ commentsテーブル（コメント）
     * 商品に対するコメントを管理するテーブル
     *
     * リレーション（関係）:
     * - user_id: コメントしたユーザー
     * - item_id: コメントされた商品
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();                                      // 主キー
            $table->foreignId('user_id')                       // コメントしたユーザーID
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('item_id')                       // コメントされた商品ID
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('content', 255);                    // コメント内容（最大255文字）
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
        Schema::dropIfExists('comments');
    }
}
