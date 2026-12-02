<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Ujian;
use App\Models\UjianSiswa;
use App\Models\User;
use Illuminate\Http\Request;

class HasilUjianController extends Controller
{
    public function index(Ujian $ujian)
    {
        $ujian->load(['mapel', 'kelas'])->loadCount('soal');

        // Ambil seluruh siswa di kelas target ujian ini
        $siswaKelas = User::where('role', 'siswa')
            ->where('kelas_id', $ujian->kelas_id)
            ->orderBy('name')
            ->get();

        // Ambil data sesi ujian yang sudah ada
        $sesiMap = UjianSiswa::where('ujian_id', $ujian->id)
            ->get()
            ->keyBy('siswa_id');

        // Gabungkan data seluruh siswa dengan status ujiannya
        $rekap = $siswaKelas->map(function ($siswa) use ($sesiMap) {
            $sesi = $sesiMap->get($siswa->id);
            return (object) [
                'siswa' => $siswa,
                'sesi' => $sesi,
                'status' => $sesi ? $sesi->status : 'belum_mulai',
                'nilai' => $sesi && $sesi->status === 'selesai' ? $sesi->nilai : null,
                'waktu_mulai' => $sesi?->waktu_mulai,
                'waktu_selesai' => $sesi?->waktu_selesai,
            ];
        });

        $stats = [
            'total_siswa' => $siswaKelas->count(),
            'selesai' => $rekap->where('status', 'selesai')->count(),
            'sedang' => $rekap->where('status', 'sedang_mengerjakan')->count(),
            'belum' => $rekap->where('status', 'belum_mulai')->count(),
            'rata_rata' => $rekap->where('status', 'selesai')->avg('nilai') ?? 0,
        ];

        return view('panel.ujian.hasil', compact('ujian', 'rekap', 'stats'));
    }

    // Reset sesi ujian siswa (jika salah pencet selesai atau kendala perangkat)
    public function resetSiswa(Ujian $ujian, User $siswa)
    {
        $sesi = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if ($sesi) {
            // Hapus sesi & jawaban lama agar siswa bisa masuk ulang dengan token
            $sesi->delete();
        }

        return back()->with('success', "Sesi ujian milik {$siswa->name} berhasil direset. Siswa dapat mengerjakan ulang.");
    }

    // Export Rekap Nilai ke CSV (Langsung rapi dibuka di Microsoft Excel / WPS)
    public function exportCsv(Ujian $ujian)
    {
        $ujian->load(['mapel', 'kelas']);

        $siswaKelas = User::where('role', 'siswa')
            ->where('kelas_id', $ujian->kelas_id)
            ->orderBy('name')
            ->get();

        $sesiMap = UjianSiswa::where('ujian_id', $ujian->id)
            ->get()
            ->keyBy('siswa_id');

        $filename = 'Rekap_Nilai_' . str_replace(' ', '_', $ujian->judul_ujian) . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($siswaKelas, $sesiMap, $ujian) {
            $file = fopen('php://output', 'w');
            // Tambahkan BOM UTF-8 agar Excel otomatis membaca pemisah kolom dengan benar
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No', 'Username / NISN', 'Nama Siswa', 'Kelas', 'Mata Pelajaran', 'Status', 'Nilai Akhir', 'Waktu Selesai']);

            foreach ($siswaKelas as $index => $siswa) {
                $sesi = $sesiMap->get($siswa->id);
                $status = $sesi ? strtoupper(str_replace('_', ' ', $sesi->status)) : 'BELUM MULAI';
                $nilai = ($sesi && $sesi->status === 'selesai') ? number_format($sesi->nilai, 2, '.', '') : '0';
                $selesai = $sesi?->waktu_selesai ? $sesi->waktu_selesai->format('d/m/Y H:i') : '-';

                fputcsv($file, [
                    $index + 1,
                    $siswa->username,
                    $siswa->name,
                    $ujian->kelas->nama_kelas,
                    $ujian->mapel->nama_mapel,
                    $status,
                    $nilai,
                    $selesai,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
