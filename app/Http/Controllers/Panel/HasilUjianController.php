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

    // Export Rekap Nilai ke Excel (.xls) tanpa package tambahan
    public function exportExcel(Ujian $ujian)
    {
        $ujian->load(['mapel', 'kelas']);

        $siswaKelas = User::where('role', 'siswa')
            ->where('kelas_id', $ujian->kelas_id)
            ->orderBy('name')
            ->get();

        $sesiMap = UjianSiswa::where('ujian_id', $ujian->id)
            ->get()
            ->keyBy('siswa_id');

        $filename = 'Rekap_Nilai_' . str_replace(' ', '_', $ujian->judul_ujian) . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        $callback = function () use ($siswaKelas, $sesiMap, $ujian) {
            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
            echo '<body>';
            echo '<table border="1">';
            echo '<thead>';
            echo '<tr style="background-color: #e2e8f0; font-weight: bold;">';
            echo '<th>No</th>';
            echo '<th>Username / NISN</th>';
            echo '<th>Nama Siswa</th>';
            echo '<th>Kelas</th>';
            echo '<th>Mata Pelajaran</th>';
            echo '<th>Status</th>';
            echo '<th>Nilai Akhir</th>';
            echo '<th>Waktu Selesai</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            foreach ($siswaKelas as $index => $siswa) {
                $sesi = $sesiMap->get($siswa->id);
                $status = $sesi ? strtoupper(str_replace('_', ' ', $sesi->status)) : 'BELUM MULAI';
                $nilai = ($sesi && $sesi->status === 'selesai') ? number_format($sesi->nilai, 2, '.', '') : '0';
                $selesai = $sesi?->waktu_selesai ? $sesi->waktu_selesai->format('d/m/Y H:i') : '-';

                echo '<tr>';
                echo '<td>' . ($index + 1) . '</td>';
                // mso-number-format:\@ mencegah NISN yang diawali angka 0 hilang di Excel
                echo '<td style="mso-number-format:\@;">' . htmlspecialchars($siswa->username) . '</td>';
                echo '<td>' . htmlspecialchars($siswa->name) . '</td>';
                echo '<td>' . htmlspecialchars($ujian->kelas->nama_kelas ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($ujian->mapel->nama_mapel ?? '-') . '</td>';
                echo '<td>' . $status . '</td>';
                echo '<td>' . $nilai . '</td>';
                echo '<td>' . $selesai . '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</body>';
            echo '</html>';
        };

        return response()->stream($callback, 200, $headers);
    }
}
