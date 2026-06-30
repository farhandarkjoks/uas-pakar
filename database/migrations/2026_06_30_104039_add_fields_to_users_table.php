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
        Schema::table('users', function (Blueprint $table) {
            // Kolom untuk Admin/Dokter
            $table->string('no_sip')->nullable()->after('role');
            $table->string('spesialisasi')->nullable()->after('no_sip');

            // Kolom untuk User/Orangtua
            $table->text('alamat')->nullable()->after('spesialisasi');
            $table->string('no_hp')->nullable()->after('alamat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_sip', 'spesialisasi', 'alamat', 'no_hp']);
        });
    }
};