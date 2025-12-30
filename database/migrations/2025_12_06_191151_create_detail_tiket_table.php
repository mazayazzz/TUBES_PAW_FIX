<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_tiket', function (Blueprint $table) {
            $table->id();

            // RELASI UTAMA
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_film');
            $table->unsignedBigInteger('id_jadwal');
            $table->unsignedBigInteger('id_lokasi');

            // DATA TIKET
            $table->integer('jumlah_tiket');
            $table->bigInteger('total_harga');

            $table->string('kode_tiket')->unique();
            $table->string('status_tiket')->default('aktif');

            $table->timestamps();

            // FOREIGN KEY
            $table->foreign('id_user')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->foreign('id_film')
                ->references('id_film')->on('film')
                ->onDelete('cascade');

            $table->foreign('id_jadwal')
                ->references('id_jadwal')->on('jadwal')
                ->onDelete('cascade');

            $table->foreign('id_lokasi')
                ->references('id_lokasi')->on('lokasi')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_tiket');
    }
};
