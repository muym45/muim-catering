<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jenis_pembayarans', function (Blueprint $table) {
            $table->id('id_jenis_pembayaran');
            $table->string('metode_pembayaran', 30);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jenis_pembayarans');
    }
};