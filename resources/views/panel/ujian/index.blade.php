@extends('layouts.panel')
@section('title', 'Paket Ujian - Panel CBT MI')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Buat Paket Ujian -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 h-fit shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Buat Paket Ujian Baru</h2>
        <form action="{{ route('panel.ujian.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Ujian</label>
                <input type="text" name="judul_ujian" required placeholder="Contoh: PTS Ganjil Fikih Kelas 4"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Mata Pelajaran</label>
                <select name="mapel_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach ($mapelList as $m)
                        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Target Kelas</label>
                <select name="kelas_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Durasi Pengerjaan (Menit)</label>
                <input type="number" name="durasi_menit" value="60" min="5" max="240" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div class="space-y-2.5 pt-1">
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="acak_soal" value="1" checked class="rounded bg-white border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Acak urutan soal tiap siswa</span>
                </label>
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="tampilkan_nilai" value="1" checked class="rounded bg-white border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Tampilkan nilai langsung setelah selesai</span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold cursor-pointer shadow-sm transition">
                Buat Paket Ujian
            </button>
        </form>
    </div>

    <!-- Daftar Paket Ujian -->
    <div class="lg:col-span-2 space-y-4">
        @forelse ($ujian as $item)
            <div class="bg-white border {{ $item->is_active ? 'border-emerald-400 ring-1 ring-emerald-500/20' : 'border-slate-200' }} rounded-2xl p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                {{ $item->is_active ? 'AKTIF (UJIAN DIBUKA)' : 'NONAKTIF (DRAFT)' }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                {{ $item->kelas->nama_kelas }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                {{ $item->mapel->nama_mapel }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900">{{ $item->judul_ujian }}</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Durasi: <strong class="text-slate-700">{{ $item->durasi_menit }} Menit</strong> &bull;
                            Jumlah Soal: <strong class="text-slate-700">{{ $item->soal_count }} Butir</strong> &bull;
                            Acak: <strong class="text-slate-700">{{ $item->acak_soal ? 'Ya' : 'Tidak' }}</strong>
                        </p>
                    </div>

                    <!-- Kotak Token Ujian -->
                    <div class="bg-amber-50/70 border border-amber-200 rounded-xl px-4 py-2.5 text-center shrink-0">
                        <p class="text-[10px] uppercase tracking-wider font-semibold text-amber-800/70">Token Ujian</p>
                        <div class="flex items-center justify-center gap-2 mt-0.5">
                            <span class="font-mono text-xl font-bold tracking-widest text-amber-700">{{ $item->token }}</span>
                            <form action="{{ route('panel.ujian.token', $item) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" title="Ganti Token Baru" class="text-xs text-amber-700/70 hover:text-amber-900 cursor-pointer transition">
                                    &#x21bb;
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-5 pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('panel.soal.index', $item) }}"
                           class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition shadow-xs">
                            Kelola Bank Soal ({{ $item->soal_count }})
                        </a>
                        <a href="{{ route('panel.ujian.hasil', $item) }}"
                           class="px-4 py-2 rounded-xl bg-cyan-50 text-cyan-700 border border-cyan-200 hover:bg-cyan-100 text-xs font-semibold transition">
                            Pantau &amp; Rekap Nilai
                        </a>
                    </div>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('panel.ujian.toggle', $item) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer {{ $item->is_active ? 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs' }}">
                                {{ $item->is_active ? 'Tutup Ujian' : 'Aktifkan Ujian' }}
                            </button>
                        </form>

                        <form action="{{ route('panel.ujian.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus paket ujian beserta seluruh soalnya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-medium cursor-pointer transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-400 shadow-sm">
                Belum ada paket ujian. Silakan buat paket ujian baru di sebelah kiri.
            </div>
        @endforelse
    </div>
</div>
@endsection