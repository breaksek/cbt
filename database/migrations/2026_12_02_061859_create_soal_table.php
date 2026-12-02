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
    Schema::create('soal', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ujian_id')->constrained('ujian')->cascadeOnDelete();
        $table->longText('pertanyaan');
        $table->string('gambar')->nullable();
        $table->string('audio')->nullable();
        $table->text('opsi_a');
        $table->text('opsi_b');
        $table->text('opsi_c');
        $table->text('opsi_d')->nullable(); // Nullable untuk soal kelas 1-3 MI (3 opsi)
        $table->enum('kunci_jawaban', ['A', 'B', 'C', 'D']);
        $table->integer('bobot')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soal');
    }
};
