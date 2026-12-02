@extends('layouts.panel')
@section('title', 'Rekap Nilai - ' . $ujian->judul_ujian)

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('panel.ujian.index') }}" class="text-xs text-emerald-400 hover:underline">&larr; Kembali ke Paket Ujian</a>
        <h1 class="text-2xl font-bold text-white mt-1">{{ $ujian->judul_ujian }}</h1>
        <p class="text-sm text-slate-400">{{ $ujian->mapel->nama_mapel }} &bull; {{ $ujian->kelas->nama_kelas }} &bull; {{ $ujian->soal_count }} Butir Soal</p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('panel.ujian.export', $ujian) }}"
           class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-semibold transition">
            Download Rekap (.CSV / Excel)
        </a>
    </div>
</div>

<!-- Kartu Statistik Kelas -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
        <p class="text-xs text-slate-400">Total Siswa Kelas</p>
        <p class="text-2xl font-bold text-white mt-1">{{ $stats['total_siswa'] }}</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
        <p class="text-xs text-slate-400">Sudah Selesai</p>
        <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $stats['selesai'] }}</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
        <p class="text-xs text-slate-400">Sedang Mengerjakan</p>
        <p class="text-2xl font-bold text-amber-400 mt-1">{{ $stats['sedang'] }}</p>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
        <p class="text-xs text-slate-400">Belum Mulai</p>
        <p class="text-2xl font-bold text-slate-400 mt-1">{{ $stats['belum'] }}</p>
    </div>
    <div class="col-span-2 lg:col-span-1 bg-slate-900 border border-indigo-500/30 rounded-2xl p-4">
        <p class="text-xs text-indigo-300">Rata-rata Nilai</p>
        <p class="text-2xl font-bold text-indigo-400 mt-1">{{ number_format($stats['rata_rata'], 1) }}</p>
    </div>
</div>

<!-- Tabel Rekap Peserta -->
<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <div class="p-5 border-b border-slate-800 flex items-center justify-between">
        <h2 class="text-base font-bold text-white">Daftar Hasil Peserta ({{ $ujian->kelas->nama_kelas }})</h2>
        <button onclick="window.location.reload()" class="text-xs text-slate-400 hover:text-white cursor-pointer">
            &#x21bb; Muat Ulang Status
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-950/60 text-slate-400 uppercase text-xs">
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
            <tbody class="divide-y divide-slate-800">
                @forelse ($rekap as $idx => $row)
                    <tr class="hover:bg-slate-800/40">
                        <td class="px-6 py-4 text-slate-400">{{ $idx + 1 }}</td>
                        <td class="px-6 py-4 font-mono text-emerald-400">{{ $row->siswa->username }}</td>
                        <td class="px-6 py-4 font-semibold text-white">{{ $row->siswa->name }}</td>
                        <td class="px-6 py-4">
                            @if ($row->status === 'selesai')
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-500/15 text-emerald-400 text-xs font-semibold">Selesai</span>
                            @elseif ($row->status === 'sedang_mengerjakan')
                                <span class="px-2.5 py-1 rounded-lg bg-amber-500/15 text-amber-300 text-xs font-semibold animate-pulse">Mengerjakan...</span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-400 text-xs">Belum Mulai</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-400 text-xs">
                            {{ $row->waktu_selesai ? $row->waktu_selesai->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if (!is_null($row->nilai))
                                <span class="text-base font-bold {{ $row->nilai >= 75 ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ number_format($row->nilai, 0) }}
                                </span>
                            @else
                                <span class="text-slate-600">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if ($row->sesi)
                                <form action="{{ route('panel.ujian.reset', [$ujian, $row->siswa]) }}" method="POST"
                                      onsubmit="return confirm('Reset ujian milik {{ $row->siswa->name }}? Seluruh jawaban sebelumnya akan dihapus dan siswa harus mengulang.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 text-rose-300 hover:bg-rose-500/25 text-xs font-medium cursor-pointer">
                                        Reset Ujian
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-600">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-8 text-center text-slate-500">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
