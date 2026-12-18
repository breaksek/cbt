@extends('layouts.panel')

@section('title', 'Paket Ujian - Panel CBT MI')

@section('content')
<div x-data="{ openAdd: false }" class="space-y-6">

    <!-- Header & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Paket Ujian</h1>
            <p class="text-sm text-slate-500">Buat paket ujian, kelola bank soal, atur token, dan pantau hasil nilai siswa.</p>
        </div>

        <button @click="openAdd = true"
            class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
            + Buat Paket Ujian
        </button>
    </div>

    <!-- Daftar Paket Ujian -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        @forelse ($ujian as $item)
            <div class="bg-white border {{ $item->is_active ? 'border-emerald-400 ring-1 ring-emerald-500/20' : 'border-slate-200' }} rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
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
                            Durasi: <strong class="text-slate-700">{{ $item->durasi_menit }} Menit</strong> •
                            Soal: <strong class="text-slate-700">{{ $item->soal_count }} Butir</strong> •
                            Acak: <strong class="text-slate-700">{{ $item->acak_soal ? 'Ya' : 'Tidak' }}</strong>
                        </p>
                    </div>

                    <!-- Kotak Token Ujian -->
                    <div class="bg-amber-50/70 border border-amber-200 rounded-xl px-4 py-2 text-center shrink-0">
                        <p class="text-[10px] uppercase tracking-wider font-semibold text-amber-800/70">Token</p>
                        <div class="flex items-center justify-center gap-2 mt-0.5">
                            <span class="font-mono text-lg font-bold tracking-widest text-amber-700">{{ $item->token }}</span>
                            <form action="{{ route('panel.ujian.token', $item) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" title="Ganti Token Baru" class="text-xs text-amber-700/70 hover:text-amber-900 cursor-pointer transition">
                                    ↻
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('panel.soal.index', $item) }}"
                           class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition shadow-xs">
                            Bank Soal ({{ $item->soal_count }})
                        </a>
                        <a href="{{ route('panel.ujian.hasil', $item) }}"
                           class="px-3.5 py-2 rounded-xl bg-cyan-50 text-cyan-700 border border-cyan-200 hover:bg-cyan-100 text-xs font-semibold transition">
                            Pantau & Nilai
                        </a>
                    </div>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('panel.ujian.toggle', $item) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer {{ $item->is_active ? 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs' }}">
                                {{ $item->is_active ? 'Tutup' : 'Aktifkan' }}
                            </button>
                        </form>

                        <form action="{{ route('panel.ujian.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus paket ujian beserta seluruh soalnya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-semibold cursor-pointer transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-500 shadow-sm">
                Belum ada paket ujian. Klik tombol <strong>+ Buat Paket Ujian</strong> untuk memulai.
            </div>
        @endforelse
    </div>

    <!-- Modal Buat Paket Ujian -->
    <div x-show="openAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openAdd = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Buat Paket Ujian Baru</h3>
                <button @click="openAdd = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form action="{{ route('panel.ujian.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Ujian</label>
                    <input type="text" name="judul_ujian" required placeholder="Contoh: PTS Ganjil Fikih Kelas 4"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Mata Pelajaran</label>
                    <select name="mapel_id" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Mapel --</option>
                        @foreach ($mapelList as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Target Kelas</label>
                    <select name="kelas_id" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Durasi Pengerjaan (Menit)</label>
                    <input type="number" name="durasi_menit" value="60" min="5" max="240" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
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

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">Buat Paket</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection