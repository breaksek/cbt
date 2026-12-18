@extends('layouts.panel')

@section('title', 'Data Kelas - Panel CBT MI')

@section('content')
<div x-data="{
    openAdd: false,
    openEdit: false,
    editData: { id: '', tingkat: '', nama_kelas: '' },
    editAction: ''
}" class="space-y-6">

    <!-- Header & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Kelas</h1>
            <p class="text-sm text-slate-500">Kelola tingkat dan nama rombongan belajar Madrasah Ibtidaiyah.</p>
        </div>

        <button @click="openAdd = true"
            class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
            + Tambah Kelas
        </button>
    </div>

    <!-- Tabel Daftar Kelas -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5 w-12">No</th>
                        <th class="px-5 py-3.5">Tingkat</th>
                        <th class="px-5 py-3.5">Nama Kelas</th>
                        <th class="px-5 py-3.5">Jumlah Siswa</th>
                        <th class="px-5 py-3.5 text-right w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kelas as $index => $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-5 py-3.5 font-medium text-emerald-600">Tingkat {{ $item->tingkat }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $item->nama_kelas }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $item->siswa_count }} Siswa</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <button
                                    @click="
                                        editData = { id: '{{ $item->id }}', tingkat: '{{ $item->tingkat }}', nama_kelas: '{{ addslashes($item->nama_kelas) }}' };
                                        editAction = '{{ route('panel.kelas.update', $item->id) }}';
                                        openEdit = true;
                                    "
                                    class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-semibold cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('panel.kelas.destroy', $item->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus kelas {{ addslashes($item->nama_kelas) }}?')">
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
                                Belum ada data kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Kelas -->
    <div x-show="openAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openAdd = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Tambah Kelas Baru</h3>
                <button @click="openAdd = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form action="{{ route('panel.kelas.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tingkat (Kelas 1 - 6 MI)</label>
                    <select name="tingkat" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}">Kelas {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Rombel</label>
                    <input type="text" name="nama_kelas" required placeholder="Contoh: Kelas 4B"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kelas -->
    <div x-show="openEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openEdit = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Edit Data Kelas</h3>
                <button @click="openEdit = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form :action="editAction" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tingkat</label>
                    <select name="tingkat" x-model="editData.tingkat" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}">Kelas {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Rombel</label>
                    <input type="text" name="nama_kelas" x-model="editData.nama_kelas" required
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