@extends('layouts.panel')
@section('title', 'Mata Pelajaran - Panel CBT MI')

@section('content')
<div x-data="{ editModal: false, editItem: {} }" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Mapel -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 h-fit shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Mata Pelajaran</h2>
        <form action="{{ route('panel.mapel.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kode Mapel</label>
                <input type="text" name="kode_mapel" required placeholder="Contoh: PJOK"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 uppercase focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" required placeholder="Contoh: Pendidikan Jasmani"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold cursor-pointer shadow-sm transition">
                Simpan Mapel
            </button>
        </form>
    </div>

    <!-- Tabel Mapel -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Daftar Mata Pelajaran MI</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-3.5">Kode</th>
                        <th class="px-6 py-3.5">Nama Mata Pelajaran</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($mapel as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-mono font-medium text-emerald-600">{{ $item->kode_mapel }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $item->nama_mapel }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button type="button"
                                    @click="editItem = {{ $item->toJson() }}; editModal = true"
                                    class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-medium cursor-pointer transition">
                                    Edit
                                </button>
                                <form action="{{ route('panel.mapel.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-medium cursor-pointer transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400">Belum ada data mata pelajaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Edit Mata Pelajaran</h3>
            <form :action="`/panel/mapel/${editItem.id}`" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kode Mapel</label>
                    <input type="text" name="kode_mapel" x-model="editItem.kode_mapel" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 uppercase focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" x-model="editItem.nama_mapel" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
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