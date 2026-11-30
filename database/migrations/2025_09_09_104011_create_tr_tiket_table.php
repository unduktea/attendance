<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration  {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('tr_tiket', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->date('tanggal');
            $table->integer('jenis_tiket');
            $table->bigInteger('value')->default(0);
            $table->text('keterangan')->nullable();
            $table->string('user_from', 20)->nullable();
            $table->string('follow_by', 20)->nullable();
            $table->date('follow_date')->nullable();
            $table->string('status', 15)->default('open');
            $table->text('ket_follow')->nullable();
            $table->integer('cabang')->default(0);
            $table->string('file', 100)->nullable();
            $table->string('file_follow', 100)->nullable();
            $table->string('created_by', 20);
            $table->date('created_date');
            $table->string('approved_by', 20)->nullable();
            $table->date('approved_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('tr_tiket');
    }
};
