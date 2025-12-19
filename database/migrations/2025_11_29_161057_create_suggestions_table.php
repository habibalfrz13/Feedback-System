<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_saran')->unique();

            $table->string('kategori');     // Pelayanan, Kebersihan, Fasilitas, dll
            $table->string('unit_bagian');  // IGD, Farmasi, Poli, dll
            $table->enum('kepentingan', ['rendah', 'sedang', 'tinggi'])->default('sedang');

            $table->text('isi_saran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sarans');
    }
};
