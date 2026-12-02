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
    Schema::create('ujian', function (Blueprint $table) {
        $table->id();
        $table->string('judul_ujian'); // Contoh: PTS Ganjil Matematika Kelas 4
        $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
        $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
        $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
        $table->integer('durasi_menit')->default(60);
        $table->string('token', 6)->unique();
        $table->boolean('acak_soal')->default(true);
        $table->boolean('tampilkan_nilai')->default(true);
        $table->boolean('is_active')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ujian');
    }
};
