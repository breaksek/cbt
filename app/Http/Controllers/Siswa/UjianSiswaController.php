<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JawabanSiswa;
use App\Models\Ujian;
use App\Models\UjianSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UjianSiswaController extends Controller
{
    // 1. Daftar Ujian Aktif untuk Kelas Siswa
    public function dashboard()
    {
        $siswa = auth()->user();

        $ujianList = Ujian::with(['mapel', 'kelas'])
            ->withCount('soal')
            ->where('kelas_id', $siswa->kelas_id)
            ->where('is_active', true)
            ->latest()
            ->get();

        // Ambil riwayat sesi pengerjaan siswa ini
        $sesiMap = UjianSiswa::where('siswa_id', $siswa->id)
            ->get()
            ->keyBy('ujian_id');

        return view('siswa.dashboard', compact('siswa', 'ujianList', 'sesiMap'));
    }

    // 2. Halaman Konfirmasi & Input Token
    public function konfirmasi(Ujian $ujian)
    {
        $siswa = auth()->user();
        abort_if($ujian->kelas_id !== $siswa->kelas_id || !$ujian->is_active, 403);

        $sesi = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        // Jika sudah sedang mengerjakan, langsung arahkan ke ruang ujian
        if ($sesi && $sesi->status === 'sedang_mengerjakan') {
            return redirect()->route('siswa.ujian.kerjakan', $ujian);
        }

        // Jika sudah selesai, arahkan ke halaman hasil
        if ($sesi && $sesi->status === 'selesai') {
            return redirect()->route('siswa.ujian.hasil', $ujian);
        }

        $ujian->load(['mapel', 'kelas'])->loadCount('soal');
        return view('siswa.konfirmasi', compact('siswa', 'ujian'));
    }

    // 3. Validasi Token & Inisialisasi Lembar Jawaban Siswa
    public function mulai(Request $request, Ujian $ujian)
    {
        $siswa = auth()->user();
        abort_if($ujian->kelas_id !== $siswa->kelas_id || !$ujian->is_active, 403);

        $request->validate([
            'token' => ['required', 'string', 'size:6'],
        ]);

        if (strtoupper(trim($request->token)) !== $ujian->token) {
            return back()->withErrors(['token' => 'Token ujian salah! Tanyakan kembali token kepada Bapak/Ibu Guru.']);
        }

        DB::transaction(function () use ($ujian, $siswa) {
            $sesi = UjianSiswa::firstOrCreate(
                ['ujian_id' => $ujian->id, 'siswa_id' => $siswa->id],
                [
                    'waktu_mulai' => now(),
                    'status' => 'sedang_mengerjakan',
                ]
            );

            // Generate slot jawaban kosong sesuai soal (diacak jika acak_soal = true)
            if ($sesi->jawaban()->count() === 0) {
                $soalQuery = $ujian->soal();
                $soalList = $ujian->acak_soal ? $soalQuery->inRandomOrder()->get() : $soalQuery->orderBy('id')->get();

                foreach ($soalList as $soal) {
                    JawabanSiswa::create([
                        'ujian_siswa_id' => $sesi->id,
                        'soal_id' => $soal->id,
                        'jawaban' => null,
                        'is_ragu' => false,
                    ]);
                }
            }
        });

        return redirect()->route('siswa.ujian.kerjakan', $ujian);
    }

    // 4. Ruang Pengerjaan Ujian (Core CBT)
    public function kerjakan(Ujian $ujian)
    {
        $siswa = auth()->user();
        $sesi = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->firstOrFail();

        if ($sesi->status === 'selesai') {
            return redirect()->route('siswa.ujian.hasil', $ujian);
        }

        // Hitung sisa waktu dari server (detik)
        $batasWaktu = $sesi->waktu_mulai->copy()->addMinutes($ujian->durasi_menit);
        $sisaDetik = (int) now()->diffInSeconds($batasWaktu, false);

        // Jika waktu ternyata sudah habis saat halaman dibuka, langsung selesaikan otomatis
        if ($sisaDetik <= 0) {
            return $this->prosesSelesai($sesi, $ujian);
        }

        // Ambil daftar soal berdasarkan urutan yang sudah di-generate di jawaban_siswa
        $lembarJawaban = JawabanSiswa::with('soal')
            ->where('ujian_siswa_id', $sesi->id)
            ->orderBy('id')
            ->get();

        $ujian->load(['mapel', 'kelas']);

        return view('siswa.kerjakan', compact('siswa', 'ujian', 'sesi', 'lembarJawaban', 'sisaDetik'));
    }

    // 5. Endpoint AJAX Autosave Jawaban & Status Ragu-Ragu
    public function simpanJawaban(Request $request, Ujian $ujian)
    {
        $siswa = auth()->user();
        $sesi = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->where('status', 'sedang_mengerjakan')
            ->firstOrFail();

        $validated = $request->validate([
            'jawaban_id' => ['required', 'exists:jawaban_siswa,id'],
            'jawaban' => ['nullable', 'in:A,B,C,D'],
            'is_ragu' => ['required', 'boolean'],
        ]);

        $item = JawabanSiswa::where('id', $validated['jawaban_id'])
            ->where('ujian_siswa_id', $sesi->id)
            ->firstOrFail();

        $item->update([
            'jawaban' => $validated['jawaban'],
            'is_ragu' => $validated['is_ragu'],
        ]);

        return response()->json(['status' => 'saved']);
    }

    // 6. Selesaikan Ujian & Hitung Nilai Otomatis
    public function selesai(Ujian $ujian)
    {
        $siswa = auth()->user();
        $sesi = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->firstOrFail();

        if ($sesi->status !== 'selesai') {
            return $this->prosesSelesai($sesi, $ujian);
        }

        return redirect()->route('siswa.ujian.hasil', $ujian);
    }

    // 7. Halaman Hasil Selesai Ujian
    public function hasil(Ujian $ujian)
    {
        $siswa = auth()->user();
        $sesi = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->where('status', 'selesai')
            ->firstOrFail();

        $ujian->load(['mapel', 'kelas']);
        $totalSoal = $sesi->jawaban()->count();
        $benar = JawabanSiswa::where('ujian_siswa_id', $sesi->id)
            ->whereHas('soal', function ($q) {
                $q->whereColumn('jawaban_siswa.jawaban', 'soal.kunci_jawaban');
            })->count();

        return view('siswa.hasil', compact('siswa', 'ujian', 'sesi', 'totalSoal', 'benar'));
    }

    private function prosesSelesai(UjianSiswa $sesi, Ujian $ujian)
    {
        $jawabanList = JawabanSiswa::with('soal')->where('ujian_siswa_id', $sesi->id)->get();

        $totalBobot = 0;
        $bobotBenar = 0;

        foreach ($jawabanList as $item) {
            if ($item->soal) {
                $totalBobot += $item->soal->bobot;
                if ($item->jawaban !== null && $item->jawaban === $item->soal->kunci_jawaban) {
                    $bobotBenar += $item->soal->bobot;
                }
            }
        }

        $nilaiAkhir = $totalBobot > 0 ? round(($bobotBenar / $totalBobot) * 100, 2) : 0;

        $sesi->update([
            'waktu_selesai' => now(),
            'status' => 'selesai',
            'nilai' => $nilaiAkhir,
        ]);

        return redirect()->route('siswa.ujian.hasil', $ujian);
    }
}
