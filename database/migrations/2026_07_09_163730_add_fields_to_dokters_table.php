<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('dokters', function (Blueprint $table) {
            // Tambahkan kolom baru
            $table->string('foto')->nullable()->after('alamat');
            $table->text('sejarah_sekolah')->nullable()->after('foto');
            $table->text('riwayat_kerja')->nullable()->after('sejarah_sekolah');
            $table->string('tempat_kerja_sekarang')->nullable()->after('riwayat_kerja');
            $table->string('status')->default('aktif')->after('tempat_kerja_sekarang');
        });
    }

    public function down()
    {
        Schema::table('dokters', function (Blueprint $table) {
            $table->dropColumn(['foto', 'sejarah_sekolah', 'riwayat_kerja', 'tempat_kerja_sekarang', 'status']);
        });
    }
};