@extends('layouts.panel')

@section('title', 'Data Siswa - Panel CBT MI')

@section('content')
<div x-data="{
    openAdd: false,
    openImport: false,
    openEdit: false,
    editData: { id: '', name: '', username: '', kelas_id: '' },
    editAction: ''
}" class="space-y-6">

    <!-- Header & Tombol Aksi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Siswa</h1>
            <p class="text-sm text-slate-500">Kelola akun peserta ujian, import Excel, dan cetak kartu.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('panel.siswa.kartu', ['kelas_id' => request('kelas_id')]) }}" target="_blank"
               class="px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-sm font-semibold transition">
                Cetak Kartu
            </a>
            <button @click="openImport = true"
                class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                Import Excel
            </button>
            <button @click="openAdd = true"
                class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                + Tambah Siswa
            </button>
        </div>
    </div>

    <!-- Filter Pencarian & Kelas -->
    <form method="GET" action="{{ route('panel.siswa.index') }}" class="flex flex-wrap gap-2">
        <select name="kelas_id" onchange="this.form.submit()"
            class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Kelas</option>
            @foreach ($kelasList as $k)
                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau username siswa..."
            class="flex-1 min-w-[200px] max-w-md px-4 py-2 rounded-xl bg-white border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium cursor-pointer">
            Cari
        </button>

        @if(request('q') || request('kelas_id'))
            <a href="{{ route('panel.siswa.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-slate-600 text-sm font-medium hover:bg-slate-50">
                Reset
            </a>
        @endif
    </form>

    <!-- Tabel Data Siswa -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5 w-12">No</th>
                        <th class="px-5 py-3.5">Username / No. Peserta</th>
                        <th class="px-5 py-3.5">Nama Siswa</th>
                        <th class="px-5 py-3.5">Kelas</th>
                        <th class="px-5 py-3.5 text-right w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($siswa as $index => $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $siswa->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-mono font-medium text-emerald-600">{{ $item->username }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $item->name }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <button
                                    @click="
                                        editData = { id: '{{ $item->id }}', name: '{{ addslashes($item->name) }}', username: '{{ addslashes($item->username) }}', kelas_id: '{{ $item->kelas_id }}' };
                                        editAction = '{{ route('panel.siswa.update', $item->id) }}';
                                        openEdit = true;
                                    "
                                    class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-semibold cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('panel.siswa.destroy', $item->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus akun siswa {{ addslashes($item->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-semibold cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($siswa->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $siswa->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Siswa -->
    <div x-show="openAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openAdd = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Tambah Akun Siswa</h3>
                <button @click="openAdd = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form action="{{ route('panel.siswa.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap Siswa</label>
                    <input type="text" name="name" required placeholder="Contoh: Aisyah Humaira"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username / No. Peserta</label>
                    <input type="text" name="username" required placeholder="Contoh: 1002"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kelas</label>
                    <select name="kelas_id" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password (Opsional)</label>
                    <input type="text" name="password" placeholder="Default: 123456"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Import Excel -->
    <div x-show="openImport" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openImport = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Import Siswa (Excel)</h3>
                <button @click="openImport = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form action="{{ route('panel.siswa.import') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center justify-between gap-2">
                    <span>Format: <strong>.xlsx / .xls / .csv</strong> (Username, Nama, Password)</span>
                    <a href="{{ route('panel.siswa.template') }}" class="text-emerald-600 font-semibold hover:underline shrink-0">
                        Unduh Template
                    </a>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Masukkan ke Kelas</label>
                    <select name="kelas_id" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pilih File Excel</label>
                    <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                        class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border file:border-emerald-200 file:bg-emerald-50 file:text-emerald-700 file:font-semibold hover:file:bg-emerald-100 file:cursor-pointer">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openImport = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">Upload & Import</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Siswa -->
    <div x-show="openEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openEdit = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Edit Data Siswa</h3>
                <button @click="openEdit = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form :action="editAction" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editData.name" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username / No. Peserta</label>
                    <input type="text" name="username" x-model="editData.username" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kelas</label>
                    <select name="kelas_id" x-model="editData.kelas_id" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru (Opsional)</label>
                    <input type="text" name="password" placeholder="Kosongkan jika tidak ingin mengubah"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openEdit = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection