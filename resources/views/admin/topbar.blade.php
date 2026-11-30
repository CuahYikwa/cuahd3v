<header class="sticky top-0 z-20 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
    <!-- Kiri: Toggle Sidebar Mobile & Judul Halaman -->
    <div class="flex items-center gap-4">
        <button
            @click="sidebarOpen = true"
            type="button"
            class="lg:hidden p-2 -ml-2 rounded-lg text-slate-500 hover:text-brand-navy hover:bg-slate-100 focus:outline-none"
            aria-label="Buka Sidebar"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div>
            <h2 class="text-base sm:text-lg font-bold text-brand-navy leading-tight">
                @yield('page_title', 'Dashboard')
            </h2>
        </div>
    </div>

    <!-- Kanan: Shortcut Website, Notifikasi & Profil Admin -->
    <div class="flex items-center gap-3 sm:gap-4">
        <a href="{{ route('home') }}" target="_blank"
           class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-brand-blue px-3 py-1.5 rounded-lg border border-slate-200 hover:border-slate-300 transition-colors">
            <span>Lihat Website</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
        </a>

        <!-- Notifikasi Pesan -->
        <a href="{{ Route::has('admin.messages.index') ? route('admin.messages.index') : '#' }}"
           class="relative p-2 rounded-lg text-slate-500 hover:text-brand-navy hover:bg-slate-100 transition-colors"
           title="Pesan Masuk">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-# TAHAP 4: Pembuatan Dashboard Admin

## 1. Tujuan Pengerjaan
Tahap ini membangun kerangka utama **Dashboard Administrator (`/admin`)** yang terpisah sepenuhnya dari antarmuka frontend publik.

Pada akhir Tahap 4, Anda memiliki:
- **Layout Master Admin** (`resources/views/layouts/admin.blade.php`) yang responsif pada desktop, tablet, dan ponsel menggunakan Alpine.js untuk *collapsible sidebar*.
- **Partials Navigasi Admin** (`sidebar.blade.php` & `topbar.blade.php`) dengan indikator *active route* dinamis, lencana (*badge*) jumlah pesan belum dibaca secara *real-time*, menu profil admin, dan tombol logout aman (`POST`).
- **`DashboardController`** yang mengagregasi statistik nyata dari MySQL (total layanan, kategori, portofolio, artikel, total pesan masuk, pesan belum dibaca, pesan terbaru, dan layanan terbaru).
- **Halaman Dashboard Utama** (`resources/views/admin/dashboard/index.blade.php`) yang menampilkan ringkasan statistik, daftar pesan pelanggan terbaru, serta ringkasan layanan dengan desain bersih, rapi, dan proporsional.

---

## 2. Perintah Terminal (Laragon Terminal / Git Bash)

Pastikan Anda berada di dalam folder `C:\laragon\www\cuahd3v`, lalu jalankan perintah berikut untuk membuat `DashboardController` dan menghapus file uji coba sementara dari Tahap 3:

```bash
php artisan make:controller Admin/DashboardController
rm -f resources/views/admin/auth/verified.blade.php