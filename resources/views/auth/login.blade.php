<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Ujian CBT - Madrasah Ibtidaiyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 text-3xl font-extrabold mb-4">
                MI
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">CBT Madrasah Ibtidaiyah</h1>
            <p class="text-slate-500 text-sm mt-1">Masukkan Username dan Password dari kartu ujian</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Username / Nomor Peserta</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                    placeholder="Contoh: 1001"
                    class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-300 text-slate-900 text-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Kata Sandi / Password</label>
                <input type="password" name="password" required
                    placeholder="••••••"
                    class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-300 text-slate-900 text-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
            </div>

            <button type="submit"
                class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-lg shadow-sm transition cursor-pointer">
                Masuk Sekarang
            </button>
        </form>
    </div>
</body>
</html>