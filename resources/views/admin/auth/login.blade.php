<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — CUAHD3V</title>
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8 text-brand-navy">

    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <a href="{{ route('home') }}" class="flex justify-center items-center gap-2">
            <span class="font-mono font-bold text-2xl tracking-tight text-brand-navy">
                CUAH<span class="text-brand-blue">D3V</span>
            </span>
        </a>
        <h1 class="mt-4 text-center text-xl font-bold tracking-tight text-brand-navy">
            Administrator Console
        </h1>
        <p class="mt-1 text-center text-sm text-slate-500">
            Masuk untuk mengelola layanan, portofolio, dan konten website.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow-sm border border-slate-200 rounded-xl sm:px-10">

            {{-- Notifikasi Sukses / Error --}}
            @if (session('success'))
                <div class="mb-5 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-sm text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5" x-data="{ showPassword: false, loading: false }" @submit="loading = true">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Email Administrator
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        autofocus
                        value="{{ old('email') }}"
                        placeholder="admin@cuahd3v.test"
                        class="block w-full rounded-lg border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-brand-blue focus:ring-brand-blue' }} px-3.5 py-2.5 text-sm text-brand-navy placeholder-slate-400 focus:outline-none focus:ring-1"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            autocomplete="current-password"
                            required
                            placeholder="••••••••••••"
                            class="block w-full rounded-lg border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-brand-blue focus:ring-brand-blue' }} px-3.5 py-2.5 pr-16 text-sm text-brand-navy placeholder-slate-400 focus:outline-none focus:ring-1"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-xs font-medium text-slate-500 hover:text-brand-navy"
                        >
                            <span x-text="showPassword ? 'Tutup' : 'Lihat'"></span>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-blue focus:ring-brand-blue">
                        <span class="text-sm text-slate-600">Ingat sesi saya</span>
                    </label>
                </div>

                <div>
                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full btn-primary py-2.5 disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                        <span x-show="!loading">Masuk ke Dashboard</span>
                        <span x-show="loading" x-cloak>Memverifikasi...</span>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <a href="{{ route('home') }}" class="text-xs font-medium text-slate-500 hover:text-brand-blue transition-colors">
                    &larr; Kembali ke Beranda Website
                </a>
            </div>
        </div>
    </div>

</body>
</html>