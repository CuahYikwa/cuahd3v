<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', \App\Models\Setting::getValue('site_name', 'CUAHD3V') . ' — Digital Services & Creative Solutions')</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::getValue('site_description', 'Solusi Digital, Akademik & Teknologi untuk individu, mahasiswa, organisasi, dan bisnis.'))">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'CUAHD3V — Digital Services & Creative Solutions')">
    <meta property="og:description" content="@yield('meta_description', \App\Models\Setting::getValue('site_description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-white text-brand-navy">

    @include('partials.frontend.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('partials.frontend.footer')

    @stack('scripts')
</body>
</html>