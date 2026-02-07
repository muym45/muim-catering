<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('detail_jenis_pembayarans', function (Blueprint $table) {
            $table->id('id_detail_jenis');
            $table->unsignedBigInteger('id_jenis_pembayaran');
            $table->string('no_rek', 25);
            $table->string('tempat_bayar', 50);
            $table->string('logo', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_jenis_pembayaran')
                  ->references('id_jenis_pembayaran')
                  ->on('jenis_pembayarans')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_jenis_pembayarans');
    }
};