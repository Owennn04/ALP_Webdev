<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // <--- Tambahkan ini
use Illuminate\Support\Facades\Hash; // <--- Tambahkan ini

return new class extends Migration
{
    public function up(): void
    {
        // 1. Membuat Tabel Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role');
            $table->string('telepon')->unique();
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Insert Hardcode Admin (Data Dummy)
        DB::table('users')->insert([
            'username' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), // Password harus di-hash
            'role' => 'admin',
            'telepon' => '081234567890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ... Tabel password_reset_tokens dan sessions tetap sama di bawah ...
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
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};