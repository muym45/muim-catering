<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('detail_pemesanans', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_pemesanan');
            $table->unsignedBigInteger('id_paket');
            $table->integer('jumlah_paket');
            $table->timestamps();

            $table->foreign('id_pemesanan')
                  ->references('id_pemesanan')
                  ->on('pemesanans')
                  ->onDelete('cascade');

            $table->foreign('id_paket')
                  ->references('id')
                  ->on('pakets')
                  ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_pemesanans');
    }
};