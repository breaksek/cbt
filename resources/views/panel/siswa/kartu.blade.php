<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Peserta Ujian CBT MI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .kartu-item { break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 p-6">

    <div class="no-print max-w-4xl mx-auto mb-6 flex items-center justify-between bg-white border border-slate-200 text-slate-900 p-4 rounded-xl shadow-sm">
        <div>
            <p class="font-bold text-sm text-slate-900">Pratinjau Kartu Peserta Ujian ({{ $siswaList->count() }} Siswa)</p>
            <p class="text-xs text-slate-500">Gunakan ukuran kertas A4 saat mencetak.</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm cursor-pointer shadow-sm transition">
            Cetak Sekarang
        </button>
    </div>

    <div class="max-w-4xl mx-auto grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach ($siswaList as $siswa)
            <div class="kartu-item bg-white border-2 border-slate-800 rounded-xl p-4 shadow-sm">
                <div class="border-b-2 border-slate-800 pb-2 mb-3 text-center">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Kartu Peserta Ujian CBT</p>
                    <h2 class="text-sm font-extrabold uppercase text-slate-900">Madrasah Ibtidaiyah</h2>
                </div>

                <table class="w-full text-xs space-y-1">
                    <tr>
                        <td class="py-1 text-slate-500 w-28">Nama Peserta</td>
                        <td class="py-1 font-bold uppercase text-slate-900">: {{ $siswa->name }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-slate-500">Kelas</td>
                        <td class="py-1 font-semibold text-slate-800">: {{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-slate-500">Username</td>
                        <td class="py-1 font-mono font-bold text-sm text-slate-900">: {{ $siswa->username }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-slate-500">Password</td>
                        <td class="py-1 font-mono font-semibold text-slate-800">: 123456 <span class="text-[10px] text-slate-400">(Default)</span></td>
                    </tr>
                </table>

                <div class="mt-3 pt-2 border-t border-dashed border-slate-300 text-[10px] text-slate-500 flex justify-between">
                    <span>Simpan kartu ini selama ujian</span>
                    <span>Token diberikan pengawas</span>
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>