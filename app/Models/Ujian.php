<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    protected $table = 'ujian';
    protected $fillable = [
        'judul_ujian', 'mapel_id', 'kelas_id', 'guru_id',
        'durasi_menit', 'token', 'acak_soal', 'tampilkan_nilai', 'is_active'
    ];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function soal()
    {
        return $this->hasMany(Soal::class, 'ujian_id');
    }

    public function peserta()
    {
        return $this->hasMany(UjianSiswa::class, 'ujian_id');
    }
}
