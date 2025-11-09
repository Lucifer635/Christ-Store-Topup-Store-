<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('game_account_id')->nullable()->after('user_id');
            $table->string('game_account_name')->nullable()->after('game_account_id');
            $table->string('game_server')->nullable()->after('game_account_name');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['game_account_id', 'game_account_name', 'game_server']);
        });
    }
};