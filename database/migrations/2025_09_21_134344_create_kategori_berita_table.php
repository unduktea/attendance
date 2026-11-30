<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('kategori_berita', function (Blueprint $table) {
            Schema::create('kategori_berita', function (Blueprint $table) {
                $table->integer('id', true); // int(11), primary key, auto increment
                $table->string('nama', 50)->unique();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('kategori_berita');
    }
};
