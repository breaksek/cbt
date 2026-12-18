@extends('layouts.panel')

@section('title', 'Mata Pelajaran - Panel CBT MI')

@section('content')
<div x-data="{
    openAdd: false,
    openEdit: false,
    editData: { id: '', kode_mapel: '', nama_mapel: '' },
    editAction: ''
}" class="space-y-6">

    <!-- Header & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mata Pelajaran</h1>
            <p class="text-sm text-slate-500">Kelola daftar kode dan nama mata pelajaran Madrasah Ibtidaiyah.</p>
        </div>

        <button @click="openAdd = true"
            class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
            + Tambah Mapel
        </button>
    </div>

    <!-- Tabel Mata Pelajaran -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5 w-12">No</th>
                        <th class="px-5 py-3.5">Kode Mapel</th>
                        <th class="px-5 py-3.5">Nama Mata Pelajaran</th>
                        <th class="px-5 py-3.5 text-right w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($mapel as $index => $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-5 py-3.5 font-mono font-medium text-emerald-600">{{ $item->kode_mapel }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $item->nama_mapel }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <button
                                    @click="
                                        editData = { id: '{{ $item->id }}', kode_mapel: '{{ addslashes($item->kode_mapel) }}', nama_mapel: '{{ addslashes($item->nama_mapel) }}' };
                                        editAction = '{{ route('panel.mapel.update', $item->id) }}';
                                        openEdit = true;
                                    "
                                    class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-semibold cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('panel.mapel.destroy', $item->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus mata pelajaran {{ addslashes($item->nama_mapel) }}?')">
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
                            <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data mata pelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Mapel -->
    <div x-show="openAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openAdd = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Tambah Mata Pelajaran</h3>
                <button @click="openAdd = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form action="{{ route('panel.mapel.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Mapel</label>
                    <input type="text" name="kode_mapel" required placeholder="Contoh: PJOK"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm uppercase focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" required placeholder="Contoh: Pendidikan Jasmani"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Mapel -->
    <div x-show="openEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openEdit = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Edit Mata Pelajaran</h3>
                <button @click="openEdit = false" class="text-slate-400 hover:text-slate-600 cursor-pointer text-xl">×</button>
            </div>
            <form :action="editAction" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Mapel</label>
                    <input type="text" name="kode_mapel" x-model="editData.kode_mapel" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm uppercase focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" x-model="editData.nama_mapel" required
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