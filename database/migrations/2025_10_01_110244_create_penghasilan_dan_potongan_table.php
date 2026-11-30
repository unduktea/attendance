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
        Schema::create('penghasilan_dan_potongan', function (Blueprint $table) {
            // Primary key baru
            $table->bigIncrements('id');

            // Kolom asli
            $table->string('no_pegawai', 10);
            $table->string('penghasilan_id', 5);
            $table->decimal('jumlah', 19, 4)->nullable();
            $table->string('periode', 10);
            $table->string('keterangan', 3)->nullable();
            $table->dateTime('tanggal_proses')->useCurrent();
            $table->dateTime('edit_date')->useCurrent();
            $table->string('user_id', 10)->nullable();
            $table->decimal('sebelum_pembulatan', 19, 4)->nullable();
            $table->decimal('setelah_pembulatan', 19, 4)->nullable();
            $table->double('parameter_numeric')->nullable();
            $table->decimal('jumlah_setelah_rapel', 19, 4)->nullable();
            $table->char('data_by', 1)->nullable();
            $table->string('npwp', 50)->nullable();

            // Tambahkan unique untuk kombinasi lama supaya tetap konsisten
            $table->unique(['no_pegawai', 'penghasilan_id', 'periode'], 'unique_penghasilan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('penghasilan_dan_potongan');
    }
};
