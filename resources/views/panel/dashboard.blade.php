@extends('layouts.panel')
@section('title', 'Dashboard - Panel CBT MI')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Selamat Datang, {{ auth()->user()->name }}</h1>
    <p class="text-slate-400 text-sm mt-1">Ringkasan data sistem ujian CBT Madrasah Ibtidaiyah</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <p class="text-sm text-slate-400">Total Rombel Kelas</p>
        <p class="text-3xl font-bold text-white mt-2">{{ $stats['total_kelas'] }}</p>
        <a href="{{ route('panel.kelas.index') }}" class="inline-block mt-4 text-xs text-emerald-400 hover:underline">Kelola Kelas &rarr;</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <p class="text-sm text-slate-400">Mata Pelajaran</p>
        <p class="text-3xl font-bold text-white mt-2">{{ $stats['total_mapel'] }}</p>
        <a href="{{ route('panel.mapel.index') }}" class="inline-block mt-4 text-xs text-emerald-400 hover:underline">Kelola Mapel &rarr;</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <p class="text-sm text-slate-400">Total Peserta Siswa</p>
        <p class="text-3xl font-bold text-white mt-2">{{ $stats['total_siswa'] }}</p>
        <a href="{{ route('panel.siswa.index') }}" class="inline-block mt-4 text-xs text-emerald-400 hover:underline">Kelola Siswa &rarr;</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <p class="text-sm text-slate-400">Paket Ujian Aktif</p>
        <p class="text-3xl font-bold text-white mt-2">{{ $stats['total_ujian'] }}</p>
        <span class="inline-block mt-4 text-xs text-slate-500">Siap di Tahap 3</span>
    </div>
</div>
@endsection
