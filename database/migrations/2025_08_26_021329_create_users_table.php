<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Wajib ada sebagai Primary Key
            $table->string('username')->unique(); // Kolom username, tidak boleh ada yang sama
            $table->string('password'); // Kolom untuk password yang sudah di-hash
            $table->string('role')->default('user'); // Direkomendasikan untuk membedakan admin
            $table->rememberToken(); // Diperlukan untuk fitur "Ingat Saya" (Remember Me)
            $table->timestamps(); // Membuat kolom created_at dan updated_at
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};