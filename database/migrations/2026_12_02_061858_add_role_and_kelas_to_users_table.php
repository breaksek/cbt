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
    Schema::table('users', function (Blueprint $table) {
        $table->string('username')->unique()->after('name'); // Untuk login mudah anak MI (misal: NISN)
        $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa')->after('password');
        $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete()->after('role');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
