@extends('layouts.panel')
@section('title', 'Dashboard - Panel CBT MI')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Selamat Datang, {{ auth()->user()->name }}</h1>
    <p class="text-slate-500 text-sm mt-1">Ringkasan data sistem ujian CBT Madrasah Ibtidaiyah</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 {{ auth()->user()->role === 'admin' ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-5">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Total Rombel Kelas</p>
        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_kelas'] }}</p>
        <a href="{{ route('panel.kelas.index') }}" class="inline-block mt-4 text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">Kelola Kelas →</a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Mata Pelajaran</p>
        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_mapel'] }}</p>
        <a href="{{ route('panel.mapel.index') }}" class="inline-block mt-4 text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">Kelola Mapel →</a>
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Guru</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_guru'] }}</p>
            <a href="{{ route('panel.guru.index') }}" class="inline-block mt-4 text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">Kelola Guru →</a>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Total Peserta Siswa</p>
        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_siswa'] }}</p>
        <a href="{{ route('panel.siswa.index') }}" class="inline-block mt-4 text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">Kelola Siswa →</a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Paket Ujian</p>
        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['total_ujian'] }}</p>
        <a href="{{ route('panel.ujian.index') }}" class="inline-block mt-4 text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">Kelola Ujian →</a>
    </div>
</div>
@endsection