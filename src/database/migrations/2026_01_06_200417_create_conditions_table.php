<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * ■ conditionsテーブル（商品の状態）
     * 商品のコンディション（状態）を管理するテーブル
     * 例：「良好」「目立った傷や汚れなし」「やや傷や汚れあり」「状態が悪い」
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conditions', function (Blueprint $table) {
            $table->id();                    // 主キー（自動採番）
            $table->string('name');          // 状態名（例：良好）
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
        Schema::dropIfExists('conditions');
    }
}
