<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — CUAHD3V Admin</title>

    <link rel="preconnect" href="[https://fonts.googleapis.com](https://fonts.googleapis.com)">
    <link rel="preconnect" href="[https://fonts.gstatic.com](https://fonts.gstatic.com)" crossorigin>
    <link href="[https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap)" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 text-brand-navy antialiased" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">
        {{-- Sidebar Navigasi --}}
        @include('partials.admin.sidebar')

        {{-- Wrapper Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            @include('partials.admin.topbar')

            {{-- Konten --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">

                {{-- Flash Notification Sukses --}}
                @if (session('success'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        class="mb-6 flex items-center justify-between gap-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-800"
                    >
                        <span>{{ session('success') }}</span>
                        <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
                    </div>
                @endif

                {{-- Flash Notification Error --}}
                @if (session('error'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        class="mb-6 flex items-center justify-between gap-4 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-sm text-rose-800"
                    >
                        <span>{{ session('error') }}</span>
                        <button type="button" @click="show = false" class="text-rose-600 hover:text-rose-900 font-bold">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200 bg-white text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} CUAHD3V Administrator Console.</span>
                <span class="font-mono">Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>