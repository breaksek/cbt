<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Ujian Siswa - CBT MI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">
    <!-- Header Siswa -->
    <header class="bg-slate-900 border-b border-slate-800">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 font-bold flex items-center justify-center text-sm">MI</span>
                <div>
                    <p class="font-bold text-white text-sm sm:text-base">{{ $siswa->name }}</p>
                    <p class="text-xs text-slate-400">No. Peserta: {{ $siswa->username }} &bull; {{ $siswa->kelas->nama_kelas ?? '-' }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600/90 hover:bg-rose-500 text-white text-xs sm:text-sm font-semibold cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white">Daftar Ujian Hari Ini</h1>
            <p class="text-slate-400 text-sm mt-1">Pilih mata pelajaran yang sedang diujikan untuk memulai.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse ($ujianList as $ujian)
                @php
                    $sesi = $sesiMap->get($ujian->id);
                    $status = $sesi ? $sesi->status : 'belum_mulai';
                @endphp

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-lg bg-indigo-500/15 text-indigo-300 text-xs font-semibold">
                                {{ $ujian->mapel->nama_mapel }}
                            </span>

                            @if ($status === 'selesai')
                                <span class="px-3 py-1 rounded-lg bg-emerald-500/15 text-emerald-400 text-xs font-bold">Sudah Selesai</span>
                            @elseif ($status === 'sedang_mengerjakan')
                                <span class="px-3 py-1 rounded-lg bg-amber-500/15 text-amber-300 text-xs font-bold">Sedang Dikerjakan</span>
                            @else
                                <span class="px-3 py-1 rounded-lg bg-slate-800 text-slate-300 text-xs font-medium">Siap Dikerjakan</span>
                            @endif
                        </div>

                        <h2 class="text-xl font-bold text-white">{{ $ujian->judul_ujian }}</h2>
                        <p class="text-sm text-slate-400 mt-2">
                            Jumlah Soal: <strong class="text-slate-200">{{ $ujian->soal_count }} Butir</strong> &bull;
                            Waktu: <strong class="text-slate-200">{{ $ujian->durasi_menit }} Menit</strong>
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-800">
                        @if ($status === 'selesai')
                            <a href="{{ route('siswa.ujian.hasil', $ujian) }}"
                               class="block w-full text-center py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-emerald-400 font-bold text-sm transition">
                                Lihat Bukti Selesai &amp; Nilai
                            </a>
                        @elseif ($status === 'sedang_mengerjakan')
                            <a href="{{ route('siswa.ujian.kerjakan', $ujian) }}"
                               class="block w-full text-center py-3.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-base transition">
                                Lanjutkan Mengerjakan &rarr;
                            </a>
                        @else
                            <a href="{{ route('siswa.ujian.konfirmasi', $ujian) }}"
                               class="block w-full text-center py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-base shadow-lg shadow-emerald-900/30 transition">
                                Mulai Ujian
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
                    <p class="text-lg font-semibold text-slate-300">Belum ada ujian yang aktif untuk kelasmu.</p>
                    <p class="text-sm text-slate-500 mt-1">Tunggu instruksi dari Bapak/Ibu Guru pengawas, lalu muat ulang halaman ini.</p>
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>