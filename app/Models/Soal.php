<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soal';
    protected $fillable = [
        'ujian_id', 'pertanyaan', 'gambar', 'audio',
        'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d',
        'kunci_jawaban', 'bobot'
    ];

    public function ujian()
    {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }
}
