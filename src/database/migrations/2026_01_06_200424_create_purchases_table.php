<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * ■ purchasesテーブル（購入情報）
     * 商品の購入情報を管理するテーブル
     * 配送先住所も購入時の情報として保存
     *
     * リレーション（関係）:
     * - user_id: 購入したユーザー
     * - item_id: 購入された商品
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();                                      // 主キー
            $table->foreignId('user_id')                       // 購入したユーザーID
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('item_id')                       // 購入された商品ID
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('payment_method');                  // 支払い方法（コンビニ/カード）
            $table->string('postal_code', 8);                  // 配送先郵便番号
            $table->string('address');                         // 配送先住所
            $table->string('building')->nullable();            // 配送先建物名（任意）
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
        Schema::dropIfExists('purchases');
    }
}
