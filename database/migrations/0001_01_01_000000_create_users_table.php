<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');                                  // BIGINT UNSIGNED, PK, auto increment
            $table->string('name', 100);                            // nama lengkap pelanggan / admin
            $table->string('email', 100)->unique();                 // email login
            $table->string('phone', 20);                            // nomor HP / WhatsApp
            $table->text('address')->nullable();                    // wajib bagi Customer (divalidasi di aplikasi)
            $table->string('password', 255);                        // hash bcrypt
            $table->enum('role', ['customer', 'admin'])->default('customer');
            $table->timestamps();                                   // created_at, updated_at (Null)
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
