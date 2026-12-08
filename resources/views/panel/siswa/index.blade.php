@extends('layouts.panel')
@section('title', 'Data Siswa - Panel CBT MI')

@section('content')
<div x-data="{ editModal: false, editItem: {} }" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Form Tambah Satuan + Form Import Excel -->
    <div class="space-y-6 h-fit">
        <!-- Form Tambah Siswa -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Akun Siswa</h2>
            <form action="{{ route('panel.siswa.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap Siswa</label>
                    <input type="text" name="name" required placeholder="Contoh: Aisyah Humaira"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Username / No. Peserta</label>
                    <input type="text" name="username" required placeholder="Contoh: 1002"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kelas</label>
                    <select name="kelas_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password (Opsional)</label>
                    <input type="text" name="password" placeholder="Kosongkan = default 123456"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold cursor-pointer shadow-sm transition">
                    Simpan Akun Siswa
                </button>
            </form>
        </div>

        <!-- Form Import Siswa Massal (Excel) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-1">
                <h2 class="text-base font-bold text-slate-900">Import Siswa (Excel)</h2>
                <a href="{{ route('panel.siswa.template') }}" class="text-xs font-medium text-emerald-600 hover:underline">
                    Unduh Template .xlsx
                </a>
            </div>
            <p class="text-xs text-slate-500 mb-4">Mendukung format <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded font-medium">.xlsx</code> dan <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded font-medium">.xls</code> (Kolom: Username, Nama, Password).</p>

            <form action="{{ route('panel.siswa.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Masukkan ke Kelas</label>
                    <select name="kelas_id" required class="w-full px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Pilih File Excel</label>
                    <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                        class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-emerald-200 file:bg-emerald-50 file:text-emerald-700 file:font-medium hover:file:bg-emerald-100 file:cursor-pointer">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm cursor-pointer shadow-sm transition">
                    Upload &amp; Import Excel
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel & Filter Siswa -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm h-fit">
        <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-slate-900">Daftar Peserta Ujian MI</h2>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" class="flex flex-wrap gap-2">
                    <select name="kelas_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-white border border-slate-300 text-sm text-slate-700 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / username..."
                        class="px-3 py-2 rounded-xl bg-white border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </form>
                <a href="{{ route('panel.siswa.kartu', ['kelas_id' => request('kelas_id')]) }}" target="_blank"
                   class="px-3.5 py-2 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 text-xs font-semibold transition">
                    Cetak Kartu Peserta
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-3.5">Username</th>
                        <th class="px-6 py-3.5">Nama Siswa</th>
                        <th class="px-6 py-3.5">Kelas</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($siswa as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-mono font-medium text-emerald-600">{{ $item->username }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $item->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button type="button"
                                    @click="editItem = {{ $item->toJson() }}; editModal = true"
                                    class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-medium cursor-pointer transition">
                                    Edit
                                </button>
                                <form action="{{ route('panel.siswa.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-medium cursor-pointer transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50/50">
            {{ $siswa->links() }}
        </div>
    </div>

    <!-- Modal Edit Siswa -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Edit Akun Siswa</h3>
            <form :action="`/panel/siswa/${editItem.id}`" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editItem.name" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Username / No. Peserta</label>
                    <input type="text" name="username" x-model="editItem.username" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kelas</label>
                    <select name="kelas_id" x-model="editItem.kelas_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Baru (Opsional)</label>
                    <input type="text" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium cursor-pointer transition">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer shadow-sm transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection