@extends('layouts.panel')
@section('title', 'Paket Ujian - Panel CBT MI')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Buat Paket Ujian -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 h-fit">
        <h2 class="text-lg font-bold text-white mb-4">Buat Paket Ujian Baru</h2>
        <form action="{{ route('panel.ujian.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Judul Ujian</label>
                <input type="text" name="judul_ujian" required placeholder="Contoh: PTS Ganjil Fikih Kelas 4"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
            </div>

            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Mata Pelajaran</label>
                <select name="mapel_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach ($mapelList as $m)
                        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Target Kelas</label>
                <select name="kelas_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Durasi Pengerjaan (Menit)</label>
                <input type="number" name="durasi_menit" value="60" min="5" max="240" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
            </div>

            <div class="space-y-2.5 pt-1">
                <label class="flex items-center gap-2.5 text-sm text-slate-300 cursor-pointer">
                    <input type="checkbox" name="acak_soal" value="1" checked class="rounded bg-slate-950 border-slate-700 text-emerald-500">
                    <span>Acak urutan soal tiap siswa</span>
                </label>
                <label class="flex items-center gap-2.5 text-sm text-slate-300 cursor-pointer">
                    <input type="checkbox" name="tampilkan_nilai" value="1" checked class="rounded bg-slate-950 border-slate-700 text-emerald-500">
                    <span>Tampilkan nilai langsung setelah selesai</span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold cursor-pointer">
                Buat Paket Ujian
            </button>
        </form>
    </div>

    <!-- Daftar Paket Ujian -->
    <div class="lg:col-span-2 space-y-4">
        @forelse ($ujian as $item)
            <div class="bg-slate-900 border {{ $item->is_active ? 'border-emerald-500/40' : 'border-slate-800' }} rounded-2xl p-6">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $item->is_active ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-slate-800 text-slate-400' }}">
                                {{ $item->is_active ? 'AKTIF (UJIAN DIBUKA)' : 'NONAKTIF (DRAFT)' }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-indigo-500/15 text-indigo-300">
                                {{ $item->kelas->nama_kelas }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-800 text-slate-300">
                                {{ $item->mapel->nama_mapel }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-white">{{ $item->judul_ujian }}</h3>
                        <p class="text-xs text-slate-400 mt-1">
                            Durasi: <strong class="text-slate-200">{{ $item->durasi_menit }} Menit</strong> &bull;
                            Jumlah Soal: <strong class="text-slate-200">{{ $item->soal_count }} Butir</strong> &bull;
                            Acak: <strong class="text-slate-200">{{ $item->acak_soal ? 'Ya' : 'Tidak' }}</strong>
                        </p>
                    </div>

                    <!-- Kotak Token Ujian -->
                    <div class="bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-center shrink-0">
                        <p class="text-[10px] uppercase tracking-wider text-slate-400">Token Ujian</p>
                        <div class="flex items-center justify-center gap-2 mt-0.5">
                            <span class="font-mono text-xl font-bold tracking-widest text-amber-400">{{ $item->token }}</span>
                            <form action="{{ route('panel.ujian.token', $item) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" title="Ganti Token Baru" class="text-xs text-slate-400 hover:text-white cursor-pointer">
                                    &#x21bb;
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-5 pt-4 border-t border-slate-800 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('panel.soal.index', $item) }}"
                       class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold transition">
                        Kelola Bank Soal ({{ $item->soal_count }})
                    </a>
                    <a href="{{ route('panel.ujian.hasil', $item) }}"
       class="px-4 py-2 rounded-xl bg-cyan-600/20 text-cyan-300 border border-cyan-500/30 hover:bg-cyan-600/30 text-xs font-semibold transition">
        Pantau &amp; Rekap Nilai
    </a>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('panel.ujian.toggle', $item) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer {{ $item->is_active ? 'bg-amber-600/20 text-amber-300 border border-amber-500/30 hover:bg-amber-600/30' : 'bg-emerald-600 hover:bg-emerald-500 text-white' }}">
                                {{ $item->is_active ? 'Tutup Ujian' : 'Aktifkan Ujian' }}
                            </button>
                        </form>

                        <form action="{{ route('panel.ujian.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus paket ujian beserta seluruh soalnya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-xl bg-rose-500/15 text-rose-300 hover:bg-rose-500/25 text-xs font-medium cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center text-slate-500">
                Belum ada paket ujian. Silakan buat paket ujian baru di sebelah kiri.
            </div>
        @endforelse
    </div>
</div>
@endsection
