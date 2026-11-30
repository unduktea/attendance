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
        Schema::create('m_status_tiket', function (Blueprint $table) {
            $table->string('id', 5)->primary();
            $table->string('status', 30);
            $table->string('kategori', 10)->default('follow up');
            $table->smallInteger('sort')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('m_status_tiket');
    }
};
