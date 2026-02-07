<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->string('nama_pelanggan', 255);
            $table->string('email')->unique();
            $table->string('password');
            $table->string('telepon', 255);
            $table->string('alamat1', 255);
            $table->string('alamat2', 255)->nullable();
            $table->string('alamat3', 255)->nullable();
            $table->string('kartu_id', 255)->nullable();
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelanggans');
    }
};