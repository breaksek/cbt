<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Ujian - {{ $ujian->judul_ujian }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <a href="{{ route('siswa.dashboard') }}" class="text-xs text-slate-400 hover:text-white">&larr; Kembali ke Daftar Ujian</a>

        <h1 class="text-2xl font-bold text-white mt-3">Konfirmasi Data Peserta</h1>
        <p class="text-sm text-slate-400 mt-1">Pastikan data di bawah ini benar sebelum memasukkan token.</p>

        <div class="mt-6 bg-slate-950 border border-slate-800 rounded-xl divide-y divide-slate-800 text-sm">
            <div class="px-4 py-3 flex justify-between">
                <span class="text-slate-400">Nama Siswa</span>
                <span class="font-bold text-white">{{ $siswa->name }}</span>
            </div>
            <div class="px-4 py-3 flex justify-between">
                <span class="text-slate-400">No. Peserta / Kelas</span>
                <span class="font-semibold text-slate-200">{{ $siswa->username }} ({{ $ujian->kelas->nama_kelas }})</span>
            </div>
            <div class="px-4 py-3 flex justify-between">
                <span class="text-slate-400">Mata Pelajaran</span>
                <span class="font-semibold text-emerald-400">{{ $ujian->mapel->nama_mapel }}</span>
            </div>
            <div class="px-4 py-3 flex justify-between">
                <span class="text-slate-400">Jumlah Soal &amp; Waktu</span>
                <span class="font-semibold text-slate-200">{{ $ujian->soal_count }} Soal ({{ $ujian->durasi_menit }} Menit)</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-5 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('siswa.ujian.mulai', $ujian) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Masukkan Token Ujian (6 Huruf/Angka)</label>
                <input type="text" name="token" maxlength="6" required autofocus
                    placeholder="Contoh: A1B2C3"
                    class="w-full px-4 py-3.5 rounded-xl bg-slate-950 border border-slate-700 text-center font-mono text-2xl font-bold tracking-widest text-amber-400 uppercase focus:outline-none focus:border-emerald-500">
            </div>

            <button type="submit"
                class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-lg shadow-lg shadow-emerald-900/30 transition cursor-pointer">
                Mulai Kerjakan Sekarang
            </button>
        </form>
    </div>
</body>
</html>
