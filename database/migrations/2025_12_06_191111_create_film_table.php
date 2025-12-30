<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('film', function (Blueprint $table) {
            $table->id('id_film');

            $table->string('judul');
            $table->integer('durasi'); // menit
            $table->string('genre');

            $table->decimal('rating', 3, 1)->nullable();

            // TAMBAHAN FINAL
            $table->decimal('harga_tiket', 10, 2)->default(0);
            $table->string('poster')->nullable();
            $table->string('trailer_link')->nullable();

            $table->enum('status', ['lagi_tayang', 'akan_tayang'])
                  ->default('akan_tayang');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('film');
    }
};
