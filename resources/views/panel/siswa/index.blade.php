@extends('layouts.panel')
@section('title', 'Data Siswa - Panel CBT MI')

@section('content')
<div x-data="{ editModal: false, editItem: {} }" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Siswa -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 h-fit">
        <h2 class="text-lg font-bold text-white mb-4">Tambah Akun Siswa</h2>
        <form action="{{ route('panel.siswa.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Nama Lengkap Siswa</label>
                <input type="text" name="name" required placeholder="Contoh: Aisyah Humaira"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Username / No. Peserta</label>
                <input type="text" name="username" required placeholder="Contoh: 1002"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Kelas</label>
                <select name="kelas_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Password (Opsional)</label>
                <input type="text" name="password" placeholder="Kosongkan = default 123456"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold cursor-pointer">
                Simpan Akun Siswa
            </button>
        </form>
            <!-- Kolom Kiri: Form Tambah Satuan + Form Import CSV -->
    <div class="space-y-6 h-fit">
        <!-- Form Tambah Siswa Satuan (tetap sama seperti sebelumnya) -->

                <!-- Form Import Siswa Massal (Excel) -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-1">
                <h2 class="text-base font-bold text-white">Import Siswa (Excel)</h2>
                <a href="{{ route('panel.siswa.template') }}" class="text-xs text-emerald-400 hover:underline">
                    Unduh Template .xlsx
                </a>
            </div>
            <p class="text-xs text-slate-400 mb-4">Mendukung format <code class="text-emerald-400">.xlsx</code> dan <code class="text-emerald-400">.xls</code> (Kolom: Username, Nama, Password).</p>

            <form action="{{ route('panel.siswa.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Masukkan ke Kelas</label>
                    <select name="kelas_id" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-sm">
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Pilih File Excel</label>
                    <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                        class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-emerald-400">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm cursor-pointer">
                    Upload &amp; Import Excel
                </button>
            </form>
        </div>
    </div>
    </div>

    <!-- Tabel & Filter Siswa -->
    <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-white">Daftar Peserta Ujian MI</h2>

            <form method="GET" class="flex flex-wrap gap-2">
                <select name="kelas_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / username..."
                    class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white">
            </form>
            <a href="{{ route('panel.siswa.kartu', ['kelas_id' => request('kelas_id')]) }}" target="_blank"
   class="px-3.5 py-2 rounded-xl bg-amber-600/20 text-amber-300 border border-amber-500/30 hover:bg-amber-600/30 text-xs font-semibold">
    Cetak Kartu Peserta
</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/60 text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3.5">Username</th>
                        <th class="px-6 py-3.5">Nama Siswa</th>
                        <th class="px-6 py-3.5">Kelas</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($siswa as $item)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-6 py-4 font-mono text-emerald-400">{{ $item->username }}</td>
                            <td class="px-6 py-4 font-semibold text-white">{{ $item->name }}</td>
                            <td class="px-6 py-4 text-slate-300">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button type="button"
                                    @click="editItem = {{ $item->toJson() }}; editModal = true"
                                    class="px-3 py-1.5 rounded-lg bg-amber-500/15 text-amber-300 hover:bg-amber-500/25 text-xs font-medium cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('panel.siswa.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 text-rose-300 hover:bg-rose-500/25 text-xs font-medium cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-800">
            {{ $siswa->links() }}
        </div>
    </div>

    <!-- Modal Edit Siswa -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-slate-900 border border-slate-700 rounded-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold text-white mb-4">Edit Akun Siswa</h3>
            <form :action="`/panel/siswa/${editItem.id}`" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editItem.name" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5">Username / No. Peserta</label>
                    <input type="text" name="username" x-model="editItem.username" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5">Kelas</label>
                    <select name="kelas_id" x-model="editItem.kelas_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5">Password Baru (Opsional)</label>
                    <input type="text" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 text-sm cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
