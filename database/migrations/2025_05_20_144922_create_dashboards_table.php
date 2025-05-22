<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDashboardsTable extends Migration
{
    public function up()
    {
        Schema::create('dashboards', function (Blueprint $table) {
            $table->id();
            $table->integer('total_pemasukan')->default(0);
            $table->integer('total_pengeluaran')->default(0);
            $table->integer('saldo')->default(0);
            $table->date('tanggal'); // Bisa simpan per bulan/tanggal
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dashboards');
    }
}
