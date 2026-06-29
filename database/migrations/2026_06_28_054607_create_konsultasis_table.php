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
    Schema::create('konsultasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('anak_id')->constrained()->onDelete('cascade');
        $table->float('hasil_bayes'); // Menyimpan hasil akhir probabilitas (misal: 0.85 untuk 85%)
        $table->string('kesimpulan'); // Contoh: "Terindikasi Disleksia Tinggi" atau "Normal"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsultasis');
    }
};
