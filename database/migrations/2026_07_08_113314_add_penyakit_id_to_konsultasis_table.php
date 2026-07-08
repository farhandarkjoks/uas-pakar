<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('konsultasis', function (Blueprint $table) {
            $table->foreignId('penyakit_id')->nullable()->after('anak_id')->constrained('penyakits')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('konsultasis', function (Blueprint $table) {
            $table->dropForeign(['penyakit_id']);
            $table->dropColumn('penyakit_id');
        });
    }
};