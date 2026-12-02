<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel CBT MI')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Top Navbar -->
    <header class="bg-slate-900 border-b border-slate-800 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('panel.dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg text-white">
                    <span class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-sm">MI</span>
                    <span>CBT Panel</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('panel.dashboard') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('panel.kelas.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.kelas.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        Data Kelas
                    </a>
                    <a href="{{ route('panel.mapel.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.mapel.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        Mata Pelajaran
                    </a>
                    <a href="{{ route('panel.siswa.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.siswa.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        Data Siswa
                    </a>
                    <a href="{{ route('panel.ujian.index') }}"
                       class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('panel.ujian.*', 'panel.soal.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        Paket Ujian
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-emerald-400 uppercase">{{ auth()->user()->role }}</p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-rose-600/90 hover:bg-rose-500 text-white text-sm font-semibold transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Sub-Nav -->
        <nav class="flex md:hidden overflow-x-auto border-t border-slate-800 px-4 py-2 gap-2 text-xs font-medium">
            <a href="{{ route('panel.dashboard') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.dashboard') ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300' }}">Dashboard</a>
            <a href="{{ route('panel.kelas.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.kelas.*') ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300' }}">Kelas</a>
            <a href="{{ route('panel.mapel.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.mapel.*') ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300' }}">Mapel</a>
            <a href="{{ route('panel.siswa.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.siswa.*') ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300' }}">Siswa</a>
            <a href="{{ route('panel.ujian.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('panel.ujian.*', 'panel.soal.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 bg-slate-800' }}">Paket Ujian</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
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
