<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Untuk MySQL, kita perlu modify column enum
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE transactions MODIFY COLUMN status ENUM('pending', 'paid', 'failed', 'expired', 'processing') DEFAULT 'pending'");
        } else {
            // Untuk database lain, kita drop dan buat ulang column
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            
            Schema::table('transactions', function (Blueprint $table) {
                $table->enum('status', ['pending', 'paid', 'failed', 'expired', 'processing'])->default('pending');
            });
        }
    }

    public function down()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE transactions MODIFY COLUMN status ENUM('pending', 'paid', 'failed', 'expired') DEFAULT 'pending'");
        } else {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            
            Schema::table('transactions', function (Blueprint $table) {
                $table->enum('status', ['pending', 'paid', 'failed', 'expired'])->default('pending');
            });
        }
    }
};