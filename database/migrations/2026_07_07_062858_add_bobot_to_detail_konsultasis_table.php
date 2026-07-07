<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
{
    Schema::table('detail_konsultasis', function (Blueprint $table) {
        $table->decimal('bobot', 5, 2)->nullable()->after('gejala_id');
    });
}

public function down()
{
    Schema::table('detail_konsultasis', function (Blueprint $table) {
        $table->dropColumn('bobot');
    });
}
};
