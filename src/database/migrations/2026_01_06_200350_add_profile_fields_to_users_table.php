<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     * usersテーブルにプロフィール関連のカラムを追加
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // プロフィール画像のパス（nullable = 空でもOK）
            $table->string('profile_image')->nullable()->after('password');
            // 郵便番号（ハイフン含む8文字：例 123-4567）
            $table->string('postal_code', 8)->nullable()->after('profile_image');
            // 住所
            $table->string('address')->nullable()->after('postal_code');
            // 建物名
            $table->string('building')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['profile_image', 'postal_code', 'address', 'building']);
        });
    }
}
