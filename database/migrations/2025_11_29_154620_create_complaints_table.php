<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();

            // Kode komplain unik untuk tracking
            $table->string('kode')->unique();

            $table->text('masalah');
            $table->json('bagian')->nullable();
            $table->longText('kronologi')->nullable();
            $table->longText('harapan')->nullable();
            $table->string('kontak')->nullable();

            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->longText('catatan_admin')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
