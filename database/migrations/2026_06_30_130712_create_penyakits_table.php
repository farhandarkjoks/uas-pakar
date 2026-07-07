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
        Schema::create('penyakits', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penyakit')->unique(); // ID unik penyakit (misal: P001)
            $table->string('nama_penyakit');           // Nama penyakit (misal: Disleksia Visual)
            $table->text('deskripsi')->nullable();     // Penjelasan detail
            $table->text('solusi')->nullable();        // Saran atau solusi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyakits');
    }
};