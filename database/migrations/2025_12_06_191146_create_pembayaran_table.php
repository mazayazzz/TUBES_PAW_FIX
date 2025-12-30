<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_detail_tiket');
            $table->unsignedBigInteger('id_user');

            $table->string('nama_pembayar');
            $table->bigInteger('total_harga');
            $table->string('metode_pembayaran');
            $table->dateTime('tanggal_pembayaran');
            $table->string('bukti_pembayaran');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
