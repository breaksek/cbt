<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UjianController extends Controller
{
    public function index()
    {
        $query = Ujian::with(['mapel', 'kelas', 'guru'])->withCount('soal');

        // Jika login sebagai guru, tampilkan ujian miliknya; admin melihat semua
        if (auth()->user()->role === 'guru') {
            $query->where('guru_id', auth()->id());
        }

        $ujian = $query->latest()->get();
        $mapelList = Mapel::orderBy('nama_mapel')->get();
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('panel.ujian.index', compact('ujian', 'mapelList', 'kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_ujian' => ['required', 'string', 'max:150'],
            'mapel_id' => ['required', 'exists:mapel,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'durasi_menit' => ['required', 'integer', 'min:5', 'max:240'],
        ]);

        Ujian::create([
            'judul_ujian' => $validated['judul_ujian'],
            'mapel_id' => $validated['mapel_id'],
            'kelas_id' => $validated['kelas_id'],
            'guru_id' => auth()->id(),
            'durasi_menit' => $validated['durasi_menit'],
            'token' => $this->generateUniqueToken(),
            'acak_soal' => $request->boolean('acak_soal'),
            'tampilkan_nilai' => $request->boolean('tampilkan_nilai'),
            'is_active' => false,
        ]);

        return back()->with('success', 'Paket ujian berhasil dibuat. Silakan tambahkan soal.');
    }

    public function toggleStatus(Ujian $ujian)
    {
        if (!$ujian->is_active && $ujian->soal()->count() === 0) {
            return back()->withErrors(['ujian' => 'Ujian tidak bisa diaktifkan karena belum memiliki soal.']);
        }

        $ujian->update(['is_active' => !$ujian->is_active]);

        $statusText = $ujian->is_active ? 'diaktifkan dan siap dikerjakan siswa.' : 'dinonaktifkan.';
        return back()->with('success', "Ujian \"{$ujian->judul_ujian}\" berhasil {$statusText}");
    }

    public function refreshToken(Ujian $ujian)
    {
        $ujian->update(['token' => $this->generateUniqueToken()]);
        return back()->with('success', "Token baru untuk ujian ini: {$ujian->token}");
    }

    public function destroy(Ujian $ujian)
    {
        $ujian->delete();
        return back()->with('success', 'Paket ujian berhasil dihapus.');
    }

    private function generateUniqueToken(): string
    {
        do {
            $token = strtoupper(Str::random(6));
        } while (Ujian::where('token', $token)->exists());

        return $token;
    }
}
