@extends('layouts.panel')
@section('title', 'Bank Soal - ' . $ujian->judul_ujian)

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('panel.ujian.index') }}" class="text-xs font-medium text-emerald-600 hover:underline">&larr; Kembali ke Paket Ujian</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $ujian->judul_ujian }}</h1>
        <p class="text-sm text-slate-500">{{ $ujian->mapel->nama_mapel }} &bull; {{ $ujian->kelas->nama_kelas }} &bull; Total {{ $ujian->soal->count() }} Soal</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Kolom Kiri: Form Tambah Satuan + Form Import Excel (5 Kolom) -->
    <div class="lg:col-span-5 space-y-6 h-fit">
        <!-- Form Tambah Soal Satuan -->
        <div x-data="{ modeOpsi: '{{ $ujian->kelas->tingkat <= 3 ? '3' : '4' }}' }" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Tambah Butir Soal</h2>

                <!-- Pilihan 3 Opsi (Kelas 1-3) atau 4 Opsi (Kelas 4-6) -->
                <div class="flex rounded-lg bg-slate-100 p-1 border border-slate-200 text-xs">
                    <button type="button" @click="modeOpsi = '3'"
                        :class="modeOpsi === '3' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-2.5 py-1 rounded-md font-medium transition cursor-pointer">3 Opsi (A-C)</button>
                    <button type="button" @click="modeOpsi = '4'"
                        :class="modeOpsi === '4' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-2.5 py-1 rounded-md font-medium transition cursor-pointer">4 Opsi (A-D)</button>
                </div>
            </div>

            <form action="{{ route('panel.soal.store', $ujian) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Pertanyaan / Teks Soal</label>
                    <textarea name="pertanyaan" rows="3" required placeholder="Tulis pertanyaan di sini..."
                        class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder:text-slate-400 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('pertanyaan') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Gambar Soal (Opsional, Max 2MB)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-emerald-200 file:bg-emerald-50 file:text-emerald-700 file:font-medium hover:file:bg-emerald-100 file:cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Audio Menyimak (Opsional, Max 5MB)</label>
                        <input type="file" name="audio" accept="audio/*"
                            class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-indigo-200 file:bg-indigo-50 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100 file:cursor-pointer">
                    </div>
                </div>

                <div class="space-y-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan A</label>
                        <input type="text" name="opsi_a" value="{{ old('opsi_a') }}" required class="w-full px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan B</label>
                        <input type="text" name="opsi_b" value="{{ old('opsi_b') }}" required class="w-full px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan C</label>
                        <input type="text" name="opsi_c" value="{{ old('opsi_c') }}" required class="w-full px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div x-show="modeOpsi === '4'">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan D</label>
                        <input type="text" name="opsi_d" value="{{ old('opsi_d') }}" :required="modeOpsi === '4'" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kunci Jawaban</label>
                        <select name="kunci_jawaban" required class="w-full px-3 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D" x-show="modeOpsi === '4'">D</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Bobot Nilai</label>
                        <input type="number" name="bobot" value="1" min="1" max="100" required
                            class="w-full px-3 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm cursor-pointer shadow-sm transition">
                    + Simpan Butir Soal
                </button>
            </form>
        </div>

        <!-- Form Import Soal Massal (Excel) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-1">
                <h2 class="text-base font-bold text-slate-900">Import Soal (Excel)</h2>
                <a href="{{ route('panel.soal.template', $ujian) }}" class="text-xs font-medium text-emerald-600 hover:underline">
                    Unduh Template .xlsx
                </a>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Format kolom: <code class="text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded font-medium">Pertanyaan, A, B, C, D, Kunci, Bobot</code>. Kosongkan kolom <strong>D</strong> untuk soal 3 opsi.
            </p>

            <form action="{{ route('panel.soal.import', $ujian) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Pilih File Excel</label>
                    <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                        class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-emerald-200 file:bg-emerald-50 file:text-emerald-700 file:font-medium hover:file:bg-emerald-100 file:cursor-pointer">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm cursor-pointer shadow-sm transition">
                    Upload &amp; Import Soal
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Soal Tersimpan (7 Kolom) -->
    <div class="lg:col-span-7 space-y-4">
        @forelse ($ujian->soal as $index => $s)
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                        Soal #{{ $index + 1 }} (Bobot: {{ $s->bobot }})
                    </span>

                    <form action="{{ route('panel.soal.destroy', [$ujian, $s]) }}" method="POST" onsubmit="return confirm('Hapus soal nomor {{ $index + 1 }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-rose-600 hover:underline cursor-pointer">Hapus Soal</button>
                    </form>
                </div>

                @if ($s->gambar)
                    <img src="{{ asset('storage/' . $s->gambar) }}" alt="Gambar Soal" class="max-h-52 rounded-xl border border-slate-200 mb-3">
                @endif

                @if ($s->audio)
                    <audio controls class="w-full mb-3 h-10">
                        <source src="{{ asset('storage/' . $s->audio) }}">
                    </audio>
                @endif

                <p class="text-slate-900 text-base leading-relaxed whitespace-pre-line mb-4">{{ $s->pertanyaan }}</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                    @foreach (['A' => $s->opsi_a, 'B' => $s->opsi_b, 'C' => $s->opsi_c, 'D' => $s->opsi_d] as $huruf => $teks)
                        @if (!is_null($teks))
                            <div class="px-3.5 py-2 rounded-xl border {{ $s->kunci_jawaban === $huruf ? 'bg-emerald-50 border-emerald-300 text-emerald-800 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-700' }}">
                                <span class="font-bold mr-1.5">{{ $huruf }}.</span> {{ $teks }}
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-400 shadow-sm">
                Belum ada butir soal pada paket ujian ini. Tambahkan soal pertama melalui formulir di samping.
            </div>
        @endforelse
    </div>
</div>
@endsection