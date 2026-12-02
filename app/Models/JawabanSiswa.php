<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';
    protected $fillable = ['ujian_siswa_id', 'soal_id', 'jawaban', 'is_ragu'];

    public function soal()
    {
        return $this->belongsTo(Soal::class, 'soal_id');
    }
}
