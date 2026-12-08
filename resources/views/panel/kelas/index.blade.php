@extends('layouts.panel')
@section('title', 'Data Kelas - Panel CBT MI')

@section('content')
<div x-data="{ editModal: false, editItem: {} }" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Kelas -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 h-fit shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Kelas Baru</h2>
        <form action="{{ route('panel.kelas.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tingkat (Kelas 1 - 6 MI)</label>
                <select name="tingkat" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}">Kelas {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Rombel</label>
                <input type="text" name="nama_kelas" required placeholder="Contoh: Kelas 4B"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold cursor-pointer shadow-sm transition">
                Simpan Kelas
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Kelas -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Daftar Kelas MI</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-3.5">Tingkat</th>
                        <th class="px-6 py-3.5">Nama Kelas</th>
                        <th class="px-6 py-3.5">Jumlah Siswa</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($kelas as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium text-emerald-600">Tingkat {{ $item->tingkat }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $item->nama_kelas }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $item->siswa_count }} Siswa</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button type="button"
                                    @click="editItem = {{ $item->toJson() }}; editModal = true"
                                    class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-medium cursor-pointer transition">
                                    Edit
                                </button>
                                <form action="{{ route('panel.kelas.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kelas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-medium cursor-pointer transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Edit Data Kelas</h3>
            <form :action="`/panel/kelas/${editItem.id}`" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tingkat</label>
                    <select name="tingkat" x-model="editItem.tingkat" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}">Kelas {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Rombel</label>
                    <input type="text" name="nama_kelas" x-model="editItem.nama_kelas" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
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