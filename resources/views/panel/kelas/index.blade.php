@extends('layouts.panel')
@section('title', 'Data Kelas - Panel CBT MI')

@section('content')
<div x-data="{ editModal: false, editItem: {} }" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Kelas -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 h-fit">
        <h2 class="text-lg font-bold text-white mb-4">Tambah Kelas Baru</h2>
        <form action="{{ route('panel.kelas.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Tingkat (Kelas 1 - 6 MI)</label>
                <select name="tingkat" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}">Kelas {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Nama Rombel</label>
                <input type="text" name="nama_kelas" required placeholder="Contoh: Kelas 4B"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold cursor-pointer">
                Simpan Kelas
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Kelas -->
    <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-800">
            <h2 class="text-lg font-bold text-white">Daftar Kelas MI</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/60 text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3.5">Tingkat</th>
                        <th class="px-6 py-3.5">Nama Kelas</th>
                        <th class="px-6 py-3.5">Jumlah Siswa</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($kelas as $item)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-6 py-4 font-medium text-emerald-400">Tingkat {{ $item->tingkat }}</td>
                            <td class="px-6 py-4 font-semibold text-white">{{ $item->nama_kelas }}</td>
                            <td class="px-6 py-4 text-slate-300">{{ $item->siswa_count }} Siswa</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button type="button"
                                    @click="editItem = {{ $item->toJson() }}; editModal = true"
                                    class="px-3 py-1.5 rounded-lg bg-amber-500/15 text-amber-300 hover:bg-amber-500/25 text-xs font-medium cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('panel.kelas.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kelas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 text-rose-300 hover:bg-rose-500/25 text-xs font-medium cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada data kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-slate-900 border border-slate-700 rounded-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold text-white mb-4">Edit Data Kelas</h3>
            <form :action="`/panel/kelas/${editItem.id}`" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5">Tingkat</label>
                    <select name="tingkat" x-model="editItem.tingkat" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}">Kelas {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5">Nama Rombel</label>
                    <input type="text" name="nama_kelas" x-model="editItem.nama_kelas" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white">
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
