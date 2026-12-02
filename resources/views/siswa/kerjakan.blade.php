<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $ujian->judul_ujian }} - CBT MI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col select-none">

@php
    $soalPayload = $lembarJawaban->values()->map(function ($item, $idx) {
        return [
            'nomor' => $idx + 1,
            'jawaban_id' => $item->id,
            'pertanyaan' => $item->soal->pertanyaan,
            'gambar' => $item->soal->gambar ? asset('storage/' . $item->soal->gambar) : null,
            'audio' => $item->soal->audio ? asset('storage/' . $item->soal->audio) : null,
            'opsi' => array_filter([
                'A' => $item->soal->opsi_a,
                'B' => $item->soal->opsi_b,
                'C' => $item->soal->opsi_c,
                'D' => $item->soal->opsi_d,
            ], fn($val) => !is_null($val)),
            'jawaban' => $item->jawaban,
            'is_ragu' => (bool) $item->is_ragu,
        ];
    });
@endphp

<div x-data="cbtEngine({
        items: {{ $soalPayload->toJson() }},
        sisaDetik: {{ $sisaDetik }},
        simpanUrl: '{{ route('siswa.ujian.simpan', $ujian) }}'
    })"
    x-init="initTimer()"
    class="flex-1 flex flex-col">

    <!-- Top Bar Ujian -->
    <header class="bg-slate-900 border-b border-slate-800 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="truncate">
                <p class="font-bold text-white text-sm sm:text-base truncate">{{ $ujian->mapel->nama_mapel }} &bull; {{ $ujian->kelas->nama_kelas }}</p>
                <p class="text-xs text-slate-400 truncate">{{ $siswa->name }} ({{ $siswa->username }})</p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <!-- Status Autosave -->
                <span x-text="saveStatus"
                    :class="saveStatus === 'Tersimpan' ? 'text-emerald-400' : 'text-amber-400'"
                    class="hidden sm:inline text-xs font-medium"></span>

                <!-- Timer -->
                <div class="px-3.5 py-1.5 rounded-xl bg-slate-950 border border-slate-700 font-mono text-base sm:text-lg font-bold"
                     :class="sisaDetik <= 300 ? 'text-rose-400 border-rose-500/50 animate-pulse' : 'text-amber-400'">
                    <span x-text="formatWaktu()"></span>
                </div>
            </div>
        </div>
    </header>

    <!-- Area Utama Soal & Navigasi Nomor -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Soal Aktif (8 Kolom) -->
        <div class="lg:col-span-8 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-800">
                    <span class="px-3.5 py-1.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 font-bold text-sm">
                        Soal Nomor <span x-text="current.nomor"></span> dari <span x-text="items.length"></span>
                    </span>
                    <span x-text="saveStatus" class="sm:hidden text-xs text-emerald-400"></span>
                </div>

                <!-- Gambar Soal Jika Ada -->
                <template x-if="current.gambar">
                    <div class="mb-5">
                        <img :src="current.gambar" alt="Gambar Soal" class="max-h-64 rounded-xl border border-slate-700">
                    </div>
                </template>

                <!-- Audio Menyimak Jika Ada -->
                <template x-if="current.audio">
                    <div class="mb-5 p-3 rounded-xl bg-slate-950 border border-slate-800">
                        <p class="text-xs text-indigo-300 font-semibold mb-1.5">Putar Audio Soal:</p>
                        <audio controls :src="current.audio" class="w-full h-10"></audio>
                    </div>
                </template>

                <!-- Teks Pertanyaan -->
                <p class="text-lg sm:text-xl text-white leading-relaxed whitespace-pre-line mb-7" x-text="current.pertanyaan"></p>

                <!-- Pilihan Jawaban Besar Ramah Anak MI -->
                <div class="space-y-3">
                    <template x-for="(teks, huruf) in current.opsi" :key="huruf">
                        <button type="button"
                            @click="pilihJawaban(huruf)"
                            :class="current.jawaban === huruf
                                ? 'bg-emerald-600/20 border-emerald-500 text-white ring-2 ring-emerald-500/40'
                                : 'bg-slate-950 border-slate-800 text-slate-200 hover:border-slate-600'"
                            class="w-full text-left p-4 rounded-2xl border transition flex items-center gap-4 cursor-pointer">
                            <span :class="current.jawaban === huruf ? 'bg-emerald-500 text-slate-950' : 'bg-slate-800 text-slate-300'"
                                  class="w-10 h-10 rounded-xl font-bold text-lg flex items-center justify-center shrink-0"
                                  x-text="huruf"></span>
                            <span class="text-base sm:text-lg leading-snug" x-text="teks"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Tombol Navigasi Bawah -->
            <div class="mt-8 pt-5 border-t border-slate-800 flex flex-wrap items-center justify-between gap-3">
                <button type="button"
                    @click="prevSoal()"
                    :disabled="activeIndex === 0"
                    class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 disabled:opacity-40 text-white font-semibold text-sm cursor-pointer">
                    &larr; Sebelumnya
                </button>

                <button type="button"
                    @click="toggleRagu()"
                    :class="current.is_ragu ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30'"
                    class="px-5 py-3 rounded-xl text-sm font-semibold transition cursor-pointer">
                    <span x-text="current.is_ragu ? '✓ Ditandai Ragu-ragu' : 'Tandai Ragu-ragu'"></span>
                </button>

                <template x-if="activeIndex < items.length - 1">
                    <button type="button"
                        @click="nextSoal()"
                        class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm cursor-pointer">
                        Berikutnya &rarr;
                    </button>
                </template>

                <template x-if="activeIndex === items.length - 1">
                    <button type="button"
                        @click="konfirmasiSelesai()"
                        class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm shadow-lg shadow-emerald-900/30 cursor-pointer">
                        Selesai Ujian
                    </button>
                </template>
            </div>
        </div>

        <!-- Kolom Navigasi Nomor Soal (4 Kolom) -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h2 class="text-sm font-bold text-white mb-4">Nomor Soal</h2>

                <div class="grid grid-cols-5 gap-2.5">
                    <template x-for="(item, idx) in items" :key="item.jawaban_id">
                        <button type="button"
                            @click="activeIndex = idx"
                            :class="[
                                activeIndex === idx ? 'ring-2 ring-white' : '',
                                item.is_ragu
                                    ? 'bg-amber-500 text-slate-950 font-bold'
                                    : (item.jawaban ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-800 text-slate-300')
                            ]"
                            class="h-11 rounded-xl text-sm flex items-center justify-center transition cursor-pointer"
                            x-text="item.nomor">
                        </button>
                    </template>
                </div>

                <!-- Keterangan Warna -->
                <div class="mt-6 pt-4 border-t border-slate-800 space-y-2 text-xs text-slate-400">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-emerald-600 inline-block"></span>
                        <span>Sudah dijawab (<strong class="text-white" x-text="totalTerjawab()"></strong>)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-amber-500 inline-block"></span>
                        <span>Ragu-ragu (<strong class="text-white" x-text="totalRagu()"></strong>)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-slate-800 inline-block"></span>
                        <span>Belum dijawab (<strong class="text-white" x-text="items.length - totalTerjawab()"></strong>)</span>
                    </div>
                </div>

                <form id="formSelesaiUjian" action="{{ route('siswa.ujian.selesai', $ujian) }}" method="POST" class="mt-6">
                    @csrf
                    <button type="button" @click="konfirmasiSelesai()"
                        class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm transition cursor-pointer">
                        Kumpulkan &amp; Selesai
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
function cbtEngine(config) {
    return {
        items: config.items,
        activeIndex: 0,
        sisaDetik: config.sisaDetik,
        simpanUrl: config.simpanUrl,
        saveStatus: 'Tersimpan',

        get current() {
            return this.items[this.activeIndex];
        },

        initTimer() {
            // 1. Timer Mundur
            const interval = setInterval(() => {
                if (this.sisaDetik <= 1) {
                    clearInterval(interval);
                    document.getElementById('formSelesaiUjian').submit();
                } else {
                    this.sisaDetik--;
                }
            }, 1000);

            // 2. Deteksi Siswa Keluar Tab / Pindah Aplikasi
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    this.pelanggaran++;
                    alert(`PERINGATAN (${this.pelanggaran}x): Kamu terdeteksi meninggalkan layar ujian! Tetap berada di halaman ujian sampai selesai.`);
                }
            });

            // 3. Blokir Klik Kanan
            document.addEventListener('contextmenu', (e) => e.preventDefault());
        },

        formatWaktu() {
            const jam = Math.floor(this.sisaDetik / 3600);
            const menit = Math.floor((this.sisaDetik % 3600) / 60);
            const detik = this.sisaDetik % 60;
            const pad = (n) => String(n).padStart(2, '0');
            return jam > 0 ? `${pad(jam)}:${pad(menit)}:${pad(detik)}` : `${pad(menit)}:${pad(detik)}`;
        },

        pilihJawaban(huruf) {
            this.current.jawaban = huruf;
            this.syncToServer();
        },

        toggleRagu() {
            this.current.is_ragu = !this.current.is_ragu;
            this.syncToServer();
        },

        nextSoal() {
            if (this.activeIndex < this.items.length - 1) this.activeIndex++;
        },

        prevSoal() {
            if (this.activeIndex > 0) this.activeIndex--;
        },

        totalTerjawab() {
            return this.items.filter(i => i.jawaban !== null).length;
        },

        totalRagu() {
            return this.items.filter(i => i.is_ragu).length;
        },

        konfirmasiSelesai() {
            const belum = this.items.length - this.totalTerjawab();
            const pesan = belum > 0
                ? `Masih ada ${belum} soal yang belum dijawab. Apakah kamu yakin ingin menyelesaikan ujian sekarang?`
                : 'Semua soal sudah dijawab. Kumpulkan jawaban ujian sekarang?';

            if (confirm(pesan)) {
                document.getElementById('formSelesaiUjian').submit();
            }
        },

        async syncToServer() {
            this.saveStatus = 'Menyimpan...';
            try {
                const res = await fetch(this.simpanUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        jawaban_id: this.current.jawaban_id,
                        jawaban: this.current.jawaban,
                        is_ragu: this.current.is_ragu
                    })
                });
                if (res.ok) {
                    this.saveStatus = 'Tersimpan';
                }
            } catch (e) {
                this.saveStatus = 'Gagal simpan (cek koneksi)';
            }
        }
    }
}
</script>
</body>
</html>
