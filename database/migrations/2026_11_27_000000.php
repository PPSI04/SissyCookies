<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom role sudah dibuat di create_users_table (enum customer/admin); lewati agar tidak duplikat.
        if (Schema::hasColumn('users', 'role')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('customer')->after('password');
        });
    }

    public function down(): void
    {
        // Kolom role dimiliki create_users_table; tidak dihapus di sini.
    }
};
