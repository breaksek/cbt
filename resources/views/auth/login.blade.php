<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Ujian CBT - Madrasah Ibtidaiyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-3xl font-bold mb-4">
                MI
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">CBT Madrasah Ibtidaiyah</h1>
            <p class="text-slate-400 text-sm mt-1">Masukkan Username dan Password dari kartu ujian</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Username / Nomor Peserta</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                    placeholder="Contoh: 1001"
                    class="w-full px-4 py-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-lg focus:outline-none focus:border-emerald-500 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Kata Sandi / Password</label>
                <input type="password" name="password" required
                    placeholder="••••••"
                    class="w-full px-4 py-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-lg focus:outline-none focus:border-emerald-500 transition">
            </div>

            <button type="submit"
                class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-lg shadow-lg shadow-emerald-900/30 transition cursor-pointer">
                Masuk Sekarang
            </button>
        </form>
    </div>
</body>
</html>