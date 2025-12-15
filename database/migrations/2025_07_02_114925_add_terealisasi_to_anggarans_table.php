<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTerealisasiToAnggaransTable extends Migration
{
    public function up()
    {
        Schema::table('anggarans', function (Blueprint $table) {
            $table->unsignedBigInteger('terealisasi')->default(0)->after('target');
        });
    }

    public function down()
    {
        Schema::table('anggarans', function (Blueprint $table) {
            $table->dropColumn('terealisasi');
        });
    }
}
