<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SoalController extends Controller
{
    public function index(Ujian $ujian)
    {
        $ujian->load(['mapel', 'kelas', 'soal']);
        return view('panel.soal.index', compact('ujian'));
    }

    public function store(Request $request, Ujian $ujian)
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'audio' => ['nullable', 'mimes:mp3,wav,ogg,m4a', 'max:5120'],
            'opsi_a' => ['required', 'string'],
            'opsi_b' => ['required', 'string'],
            'opsi_c' => ['required', 'string'],
            'opsi_d' => ['nullable', 'string'],
            'kunci_jawaban' => ['required', 'in:A,B,C,D'],
            'bobot' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        // Pastikan kunci jawaban bukan D jika opsi D dikosongkan (mode 3 opsi kelas 1-3 MI)
        if (empty(trim($validated['opsi_d'] ?? '')) && $validated['kunci_jawaban'] === 'D') {
            return back()->withErrors(['kunci_jawaban' => 'Kunci jawaban tidak boleh D jika Opsi D dikosongkan.'])->withInput();
        }

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('soal/gambar', 'public');
        }

        $audioPath = null;
        if ($request->hasFile('audio')) {
            $audioPath = $request->file('audio')->store('soal/audio', 'public');
        }

        Soal::create([
            'ujian_id' => $ujian->id,
            'pertanyaan' => $validated['pertanyaan'],
            'gambar' => $gambarPath,
            'audio' => $audioPath,
            'opsi_a' => $validated['opsi_a'],
            'opsi_b' => $validated['opsi_b'],
            'opsi_c' => $validated['opsi_c'],
            'opsi_d' => filled($validated['opsi_d'] ?? null) ? $validated['opsi_d'] : null,
            'kunci_jawaban' => $validated['kunci_jawaban'],
            'bobot' => $validated['bobot'] ?? 1,
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan ke paket ujian.');
    }

    public function destroy(Ujian $ujian, Soal $soal)
    {
        abort_if($soal->ujian_id !== $ujian->id, 404);

        if ($soal->gambar) {
            Storage::disk('public')->delete($soal->gambar);
        }
        if ($soal->audio) {
            Storage::disk('public')->delete($soal->audio);
        }

        $soal->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }
}
