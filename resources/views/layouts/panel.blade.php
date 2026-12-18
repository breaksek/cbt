<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel CBT MI')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Top Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('panel.dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg text-slate-900">
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center text-sm font-extrabold">MI</span>
                    <span>CBT Panel</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('panel.dashboard') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.dashboard') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('panel.kelas.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.kelas.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Data Kelas
                    </a>
                    <a href="{{ route('panel.mapel.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.mapel.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Mata Pelajaran
                    </a>
                    <a href="{{ route('panel.siswa.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.siswa.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Data Siswa
                    </a>
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('panel.guru.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.guru.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Data Guru
                    </a>
                    @endif
                    <a href="{{ route('panel.ujian.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.ujian.*', 'panel.soal.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Paket Ujian
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-emerald-600 font-medium uppercase">{{ auth()->user()->role }}</p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition cursor-pointer shadow-sm">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Sub-Nav -->
        <nav class="flex md:hidden overflow-x-auto border-t border-slate-200 bg-slate-50/80 px-4 py-2 gap-2 text-xs font-medium">
            <a href="{{ route('panel.dashboard') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.dashboard') ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Dashboard</a>
            <a href="{{ route('panel.kelas.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.kelas.*') ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Kelas</a>
            <a href="{{ route('panel.mapel.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.mapel.*') ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Mapel</a>
            <a href="{{ route('panel.siswa.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.siswa.*') ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Siswa</a>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('panel.guru.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.guru.*') ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Guru</a>
            @endif
            <a href="{{ route('panel.ujian.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.ujian.*', 'panel.soal.*') ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Paket Ujian</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>