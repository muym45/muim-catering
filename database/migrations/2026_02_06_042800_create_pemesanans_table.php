<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_jenis_bayar');
            $table->string('no_resi', 30)->nullable();
            $table->dateTime('tgl_pesanan');
            $table->enum('status_pesanan', [
                'Menunggu Konfirmasi',
                'Sedang Diproses',
                'Menunggu Kurir',
                'Sedang Dikirim',
                'Tiba Ditujuan'
            ])->default('Menunggu Konfirmasi');
            $table->decimal('total_bayar', 20, 2);
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('pelanggans')
                  ->onDelete('cascade');

            $table->foreign('id_jenis_bayar')
                  ->references('id_jenis_pembayaran')
                  ->on('jenis_pembayarans')
                  ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemesanans');
    }
};