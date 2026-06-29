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
    Schema::create('gejalas', function (Blueprint $table) {
        $table->id();
        $table->string('kode_gejala')->unique(); // Contoh: G01, G02
        $table->text('nama_gejala'); // Contoh: "Kesulitan membedakan huruf b dan d"
        $table->float('bobot'); // Nilai probabilitas P(G|H), misal: 0.8, 0.6
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gejalas');
    }
};
