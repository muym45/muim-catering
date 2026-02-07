<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pengirimans', function (Blueprint $table) {
            $table->id('id_pengiriman');
            $table->dateTime('tgl_kirim');
            $table->dateTime('tgl_liba')->nullable();
            $table->enum('status_kirim', [
                'Sedang Dikirim',
                'Tiba Ditujuan'
            ])->default('Sedang Dikirim');
            $table->string('bukti_foto', 255)->nullable();
            $table->unsignedBigInteger('id_pesan');
            $table->unsignedBigInteger('id_user');
            $table->timestamps();

            $table->foreign('id_pesan')
                  ->references('id_pemesanan')
                  ->on('pemesanans')
                  ->onDelete('cascade');

            $table->foreign('id_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengirimans');
    }
};