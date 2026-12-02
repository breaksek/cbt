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
    Schema::create('jawaban_siswa', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ujian_siswa_id')->constrained('ujian_siswa')->cascadeOnDelete();
        $table->foreignId('soal_id')->constrained('soal')->cascadeOnDelete();
        $table->enum('jawaban', ['A', 'B', 'C', 'D'])->nullable();
        $table->boolean('is_ragu')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_siswa');
    }
};
