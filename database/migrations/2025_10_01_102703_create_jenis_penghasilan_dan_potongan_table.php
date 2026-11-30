<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration  {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('jenis_penghasilan_dan_potongan', function (Blueprint $table) {
            $table->string('id', 5)->primary();
            $table->string('name', 50)->nullable();
            $table->string('jenis', 2)->nullable();
            $table->string('tipe_penghasilan_id', 1)->nullable();
            $table->string('plus_minus', 1)->nullable();
            $table->tinyInteger('sort')->nullable();
            $table->boolean('terkena_pajak')->nullable();
            $table->string('group_pajak', 10)->nullable();
            $table->string('parameter_pajak', 5)->nullable();
            $table->char('aktif', 1)->nullable();
            $table->string('jenis_pajak_id', 2)->nullable();
            $table->string('mata_uang_id', 5)->nullable();
            $table->string('id_fix', 5)->nullable();
            $table->boolean('tax_company')->nullable();
            $table->boolean('tax_employee')->nullable();
            $table->string('sinkron_id', 5)->nullable();
            $table->string('group_component', 100)->nullable();
            $table->char('check_daily_history', 1)->nullable();
            $table->char('check_ll', 1)->nullable();
            $table->char('check_hk', 1)->nullable();
            $table->char('check_hl', 1)->nullable();
            $table->char('check_hln', 1)->nullable();
            $table->char('check_dinas_luar', 1)->nullable();
            $table->char('check_absen', 1)->nullable();
            $table->string('post_data', 10)->nullable();
            $table->char('check_shift', 1)->nullable();
            $table->dateTime('input_date')->nullable();
            $table->string('input_by', 10)->nullable();
            $table->dateTime('edit_date')->nullable();
            $table->string('edit_by', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('jenis_penghasilan_dan_potongan');
    }
};
