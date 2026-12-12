<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        $query = User::with('kelas')->where('role', 'siswa');

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $siswa = $query->orderBy('kelas_id')->orderBy('name')->paginate(15)->withQueryString();

        return view('panel.siswa.index', compact('siswa', 'kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:30', 'unique:users,username'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['username'] . '@siswa.mi.sch.id',
            'password' => Hash::make($validated['password'] ?: '123456'),
            'role' => 'siswa',
            'kelas_id' => $validated['kelas_id'],
        ]);

        return back()->with('success', 'Akun siswa berhasil ditambahkan.');
    }

    public function update(Request $request, User $siswa)
    {
        abort_if($siswa->role !== 'siswa', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:30', 'unique:users,username,' . $siswa->id],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['username'] . '@siswa.mi.sch.id',
            'kelas_id' => $validated['kelas_id'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $siswa->update($data);

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $siswa)
    {
        abort_if($siswa->role !== 'siswa', 404);
        $siswa->delete();
        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

        // Cetak Kartu Peserta Ujian per Kelas atau Semua Siswa
    public function cetakKartu(Request $request)
    {
        $query = User::with('kelas')->where('role', 'siswa');

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $siswaList = $query->orderBy('kelas_id')->orderBy('name')->get();

        return view('panel.siswa.kartu', compact('siswaList'));
    }

        // Unduh Template Excel (.xlsx) agar format kolom operator seragam
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa');

        // Header Kolom
        $sheet->setCellValue('A1', 'Username/Nomor Peserta');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Password');

        // Contoh Pengisian Baris 2 & 3
        $sheet->setCellValue('A2', '1005');
        $sheet->setCellValue('B2', 'Muhammad Al-Fatih');
        $sheet->setCellValue('C2', '123456');

        $sheet->setCellValue('A3', '1006');
        $sheet->setCellValue('B3', 'Khadijah Azzahra');
        $sheet->setCellValue('C3', '123456');

        foreach (['A', 'B', 'C'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Template_Import_Siswa_MI.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // Import Akun Siswa Massal dari File Excel (.xlsx, .xls) atau .csv
    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:4096'],
            'kelas_id' => ['required', 'exists:kelas,id'],
        ]);

        $spreadsheet = IOFactory::load($request->file('file_excel')->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $berhasil = 0;

        foreach ($rows as $index => $row) {
            // Lewati baris pertama jika merupakan header tabel
            if ($index === 0 && isset($row[0]) && str_contains(strtolower((string) $row[0]), 'username')) {
                continue;
            }

            $username = trim((string) ($row[0] ?? ''));
            $nama = trim((string) ($row[1] ?? ''));
            $password = trim((string) ($row[2] ?? '123456'));

            if ($username === '' || $nama === '') {
                continue;
            }

            User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $nama,
                    'email' => $username . '@breaksek.my.id',
                    'password' => Hash::make($password ?: '123456'),
                    'role' => 'siswa',
                    'kelas_id' => $request->kelas_id,
                ]
            );
            $berhasil++;
        }

        return back()->with('success', "Import Excel selesai: {$berhasil} akun siswa berhasil ditambahkan/diperbarui.");
    }
}
