@extends('layouts.panel')

@section('title', 'Data Guru - CBT MI')

@section('content')
<div x-data="{
    openAdd: false,
    openEdit: false,
    editData: { id: '', name: '', username: '', email: '' },
    editAction: ''
}" class="space-y-6">

    <!-- Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Guru</h1>
            <p class="text-sm text-slate-500">Kelola akun guru untuk membuat paket ujian dan soal.</p>
        </div>

        <button @click="openAdd = true"
            class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
            + Tambah Guru
        </button>
    </div>

    <!-- Filter Pencarian -->
    <form method="GET" action="{{ route('panel.guru.index') }}" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, atau email guru..."
            class="flex-1 max-w-md px-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium cursor-pointer">
            Cari
        </button>
        @if(request('q'))
            <a href="{{ route('panel.guru.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-slate-600 text-sm font-medium hover:bg-slate-50">
                Reset
            </a>
        @endif
    </form>

    <!-- Tabel Data Guru -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5 w-12">No</th>
                        <th class="px-5 py-3.5">Nama Guru</th>
                        <th class="px-5 py-3.5">Username / NIP</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5 text-right w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($guru as $index => $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $guru->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $item->name }}</td>
                            <td class="px-5 py-3.5 font-mono text-slate-700">{{ $item->username }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $item->email }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <button
                                    @click="
                                        editData = { id: '{{ $item->id }}', name: '{{ addslashes($item->name) }}', username: '{{ addslashes($item->username) }}', email: '{{ addslashes($item->email) }}' };
                                        editAction = '{{ route('panel.guru.update', $item->id) }}';
                                        openEdit = true;
                                    "
                                    class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-semibold cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('panel.guru.destroy', $item->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus akun guru {{ addslashes($item->name) }}?')">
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
                                Belum ada data guru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($guru->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $guru->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Guru -->
    <div x-show="openAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openAdd = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Tambah Akun Guru</h3>
                <button @click="openAdd = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">×</button>
            </div>
            <form action="{{ route('panel.guru.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username / NIP</label>
                    <input type="text" name="username" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email (Opsional)</label>
                    <input type="email" name="email" placeholder="Kosongkan untuk generate otomatis" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password (Opsional)</label>
                    <input type="text" name="password" placeholder="Default: 123456" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Guru -->
    <div x-show="openEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="openEdit = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Edit Data Guru</h3>
                <button @click="openEdit = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">×</button>
            </div>
            <form :action="editAction" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editData.name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username / NIP</label>
                    <input type="text" name="username" x-model="editData.username" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" x-model="editData.email" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru (Opsional)</label>
                    <input type="text" name="password" placeholder="Kosongkan jika tidak ingin mengubah" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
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