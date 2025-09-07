<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profilprovinsi', function (Blueprint $table) {
            $table->id();
            $table->string('title');         // judul
            $table->text('description');     // deskripsi
            $table->string('link')->nullable(); // link opsional
            $table->string('image')->nullable(); // gambar opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profilprovinsi');
    }
};
