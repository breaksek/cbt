<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Selesai - CBT MI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center shadow-2xl">
        <div class="w-16 h-16 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-3xl flex items-center justify-center mx-auto mb-4">
            &#10003;
        </div>

        <h1 class="text-2xl font-bold text-white">Alhamdulillah, Ujian Selesai!</h1>
        <p class="text-sm text-slate-400 mt-1">Jawabanmu telah berhasil disimpan ke sistem.</p>

        <div class="mt-6 bg-slate-950 border border-slate-800 rounded-xl p-4 text-left text-sm space-y-2">
            <p class="text-slate-400">Nama: <strong class="text-white">{{ $siswa->name }}</strong></p>
            <p class="text-slate-400">Mata Pelajaran: <strong class="text-white">{{ $ujian->mapel->nama_mapel }}</strong></p>
            <p class="text-slate-400">Waktu Selesai: <strong class="text-white">{{ $sesi->waktu_selesai?->format('d M Y, H:i') }} WIB</strong></p>
        </div>

        @if ($ujian->tampilkan_nilai)
            <div class="mt-5 p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30">
                <p class="text-xs uppercase tracking-wider text-emerald-300">Nilai Akhir Kamu</p>
                <p class="text-5xl font-extrabold text-emerald-400 mt-1">{{ number_format($sesi->nilai, 0) }}</p>
                <p class="text-xs text-slate-400 mt-2">Benar {{ $benar }} dari {{ $totalSoal }} soal</p>
            </div>
        @endif

        <a href="{{ route('siswa.dashboard') }}"
           class="mt-6 block w-full py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm transition">
            Kembali ke Beranda Ujian
        </a>
    </div>
</body>
</html>
