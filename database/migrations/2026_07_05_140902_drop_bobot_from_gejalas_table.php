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
        Schema::table('gejalas', function (Blueprint $table) {
            // Menghapus kolom bobot
            $table->dropColumn('bobot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gejalas', function (Blueprint $table) {
            // Jika ingin membatalkan (rollback), tambahkan kembali kolomnya
            $table->float('bobot')->after('nama_gejala');
        });
    }
};