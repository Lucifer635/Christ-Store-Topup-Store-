<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('games', function (Blueprint $table) {
            // Ubah kolom description untuk allow null atau default value
            $table->text('description')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('games', function (Blueprint $table) {
            $table->text('description')->nullable(false)->change();
        });
    }
};