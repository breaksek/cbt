<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

    public function downloadTemplate(Ujian $ujian)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header Kolom
        $headers = ['Pertanyaan', 'Opsi A', 'Opsi B', 'Opsi C', 'Opsi D (Kosongkan jika 3 opsi)', 'Kunci (A/B/C/D)', 'Bobot'];
        $sheet->fromArray($headers, null, 'A1');

        // Contoh Baris Data
        $contoh = [
            ['Berapa hasil dari 5 + 7?', '10', '11', '12', '13', 'C', 1],
            ['Rukun Islam yang pertama adalah...', 'Salat', 'Syahadat', 'Puasa', '', 'B', 1],
        ];
        $sheet->fromArray($contoh, null, 'A2');

        // Auto-size kolom
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Template_Soal_' . str($ujian->judul_ujian)->slug('_') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request, Ujian $ujian)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $spreadsheet = IOFactory::load($request->file('file_excel')->getPathname());
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $berhasil = 0;

        foreach ($rows as $index => $row) {
            // Lewati baris header (baris pertama) atau baris kosong
            if ($index === 0 || empty(trim((string) ($row[0] ?? '')))) {
                continue;
            }

            $pertanyaan = trim((string) $row[0]);
            $opsiA      = trim((string) ($row[1] ?? ''));
            $opsiB      = trim((string) ($row[2] ?? ''));
            $opsiC      = trim((string) ($row[3] ?? ''));
            $opsiD      = isset($row[4]) && trim((string) $row[4]) !== '' ? trim((string) $row[4]) : null;
            $kunci      = strtoupper(trim((string) ($row[5] ?? 'A')));
            $bobot      = is_numeric($row[6] ?? null) ? (int) $row[6] : 1;

            // Validasi minimal opsi A-C terisi dan kunci valid
            if ($opsiA === '' || $opsiB === '' || $opsiC === '') {
                continue;
            }

            $validKunci = is_null($opsiD) ? ['A', 'B', 'C'] : ['A', 'B', 'C', 'D'];
            if (!in_array($kunci, $validKunci, true)) {
                $kunci = 'A';
            }

            $ujian->soal()->create([
                'pertanyaan'    => $pertanyaan,
                'opsi_a'        => $opsiA,
                'opsi_b'        => $opsiB,
                'opsi_c'        => $opsiC,
                'opsi_d'        => $opsiD,
                'kunci_jawaban' => $kunci,
                'bobot'         => max(1, $bobot),
            ]);

            $berhasil++;
        }

        return back()->with('success', "Berhasil mengimpor {$berhasil} butir soal dari Excel.");
    }
}
