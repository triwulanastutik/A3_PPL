<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel ke database
     */
    public function up(): void
    {
        // tabel users untuk login admin
        Schema::create('users', function (Blueprint $table) {

            // primary key auto increment
            $table->id();

            // nama admin
            $table->string('name');

            // email untuk login (tidak boleh sama)
            $table->string('email')->unique();

            // password yang sudah di-hash
            $table->string('password');

            // created_at dan updated_at
            $table->timestamps();
        });

        // tabel session login
        Schema::create('sessions', function (Blueprint $table) {

            // id session
            $table->string('id')->primary();

            // id user yang login
            $table->foreignId('user_id')->nullable()->index();

            // ip user
            $table->string('ip_address', 45)->nullable();

            // browser/device user
            $table->text('user_agent')->nullable();

            // data session
            $table->longText('payload');

            // aktivitas terakhir user
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Menghapus tabel saat rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};