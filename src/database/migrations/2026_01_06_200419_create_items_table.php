<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * ■ itemsテーブル（商品）
     * 出品された商品の情報を管理するテーブル
     *
     * リレーション（関係）:
     * - user_id: 出品したユーザー（多対1）
     * - condition_id: 商品の状態（多対1）
     *
     * @return void
     */
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();                                      // 主キー
            $table->foreignId('user_id')                       // 出品者のユーザーID
                  ->constrained()                              // usersテーブルと外部キー制約
                  ->onDelete('cascade');                       // ユーザー削除時に商品も削除
            $table->foreignId('condition_id')                  // 商品の状態ID
                  ->constrained()                              // conditionsテーブルと外部キー制約
                  ->onDelete('cascade');
            $table->string('name');                            // 商品名
            $table->string('brand')->nullable();               // ブランド名（任意）
            $table->text('description');                       // 商品説明
            $table->integer('price');                          // 価格
            $table->string('image');                           // 商品画像のパス
            $table->boolean('is_sold')->default(false);        // 売却済みフラグ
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
        Schema::dropIfExists('items');
    }
}
