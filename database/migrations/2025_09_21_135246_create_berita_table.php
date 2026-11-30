<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->integer('id', true); // int(11), primary key, auto increment
            $table->dateTime('tanggal');
            $table->string('judul', 255); // ubah ke string agar lebih masuk akal
            $table->text('deskripsi');
            $table->unsignedInteger('kategori');

            // foreign key ke kategori_berita
            $table->foreign('kategori')
                ->references('id')
                ->on('kategori_berita')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
