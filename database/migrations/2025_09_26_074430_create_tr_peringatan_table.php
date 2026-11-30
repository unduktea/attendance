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
        Schema::create('tr_peringatan', function (Blueprint $table) {
            Schema::create('tr_peringatan', function (Blueprint $table) {
                $table->string('nomer', 20)->primary();
                $table->string('kepada', 20);
                $table->integer('jenis');
                $table->date('tanggal');
                $table->date('pelaksanaan1');
                $table->date('pelaksanaan2');
                $table->date('berlaku1');
                $table->date('berlaku2');
                $table->string('pemberi', 20)->nullable();
                $table->text('uraian')->nullable();
                $table->string('tahu1', 20)->nullable();
                $table->string('tahu2', 20)->nullable();
                $table->string('tahu3', 20)->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('tr_peringatan');
    }
};
