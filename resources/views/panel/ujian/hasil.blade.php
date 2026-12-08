@extends('layouts.panel')
@section('title', 'Rekap Nilai - ' . $ujian->judul_ujian)

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('panel.ujian.index') }}" class="text-xs font-medium text-emerald-600 hover:underline">&larr; Kembali ke Paket Ujian</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $ujian->judul_ujian }}</h1>
        <p class="text-sm text-slate-500">{{ $ujian->mapel->nama_mapel }} &bull; {{ $ujian->kelas->nama_kelas }} &bull; {{ $ujian->soal_count }} Butir Soal</p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('panel.ujian.export', $ujian) }}"
           class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition shadow-sm">
            Download Rekap (.CSV / Excel)
        </a>
    </div>
</div>

<!-- Kartu Statistik Kelas -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-medium text-slate-500">Total Siswa Kelas</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_siswa'] }}</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-medium text-slate-500">Sudah Selesai</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['selesai'] }}</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-medium text-slate-500">Sedang Mengerjakan</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['sedang'] }}</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-medium text-slate-500">Belum Mulai</p>
        <p class="text-2xl font-bold text-slate-500 mt-1">{{ $stats['belum'] }}</p>
    </div>
    <div class="col-span-2 lg:col-span-1 bg-indigo-50/70 border border-indigo-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold text-indigo-700">Rata-rata Nilai</p>
        <p class="text-2xl font-bold text-indigo-600 mt-1">{{ number_format($stats['rata_rata'], 1) }}</p>
    </div>
</div>

<!-- Tabel Rekap Peserta -->
<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Daftar Hasil Peserta ({{ $ujian->kelas->nama_kelas }})</h2>
        <button onclick="window.location.reload()" class="text-xs font-medium text-slate-500 hover:text-slate-900 cursor-pointer transition">
            &#x21bb; Muat Ulang Status
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-6 py-3.5">No</th>
                    <th class="px-6 py-3.5">Username</th>
                    <th class="px-6 py-3.5">Nama Siswa</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Waktu Selesai</th>
                    <th class="px-6 py-3.5">Nilai</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($rekap as $idx => $row)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-slate-500">{{ $idx + 1 }}</td>
                        <td class="px-6 py-4 font-mono font-medium text-emerald-600">{{ $row->siswa->username }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $row->siswa->name }}</td>
                        <td class="px-6 py-4">
                            @if ($row->status === 'selesai')
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">Selesai</span>
                            @elseif ($row->status === 'sedang_mengerjakan')
                                <span class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold animate-pulse">Mengerjakan...</span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-600 text-xs font-medium">Belum Mulai</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-xs">
                            {{ $row->waktu_selesai ? $row->waktu_selesai->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if (!is_null($row->nilai))
                                <span class="text-base font-bold {{ $row->nilai >= 75 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ number_format($row->nilai, 0) }}
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if ($row->sesi)
                                <form action="{{ route('panel.ujian.reset', [$ujian, $row->siswa]) }}" method="POST"
                                      onsubmit="return confirm('Reset ujian milik {{ $row->siswa->name }}? Seluruh jawaban sebelumnya akan dihapus dan siswa harus mengulang.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-medium cursor-pointer transition">
                                        Reset Ujian
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-8 text-center text-slate-400">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection