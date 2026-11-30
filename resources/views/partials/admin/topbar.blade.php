<header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between shrink-0">
    {{-- Kiri: Tombol Hamburger Mobile & Judul Halaman --}}
    <div class="flex items-center gap-3">
        <button
            type="button"
            @click="sidebarOpen = true"
            class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-brand-navy focus:outline-none"
            aria-label="Buka Menu Sidebar"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <h1 class="text-base sm:text-lg font-bold text-brand-navy tracking-tight">
            @yield('page_title', 'Dashboard')
        </h1>
    </div>

    {{-- Kanan: Info Akun Admin --}}
    <div class="flex items-center">
        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 group">
            <div class="w-8 h-8 rounded-lg bg-brand-navy text-white font-mono text-xs font-bold flex items-center justify-center uppercase">
                {{ substr(Auth::user()->name ?? 'AD', 0, 2) }}
            </div>
            <div class="hidden sm:block text-left">
                <p class="text-xs font-bold text-brand-navy group-hover:text-brand-blue transition-colors leading-tight">
                    {{ Auth::user()->name ?? 'CUAHD3V Admin' }}
                </p>
                <p class="text-[11px] font-mono text-slate-500 leading-tight">
                    {{ Auth::user()->email ?? 'admin@cuahd3v.test' }}
                </p>
            </div>
        </a>
    </div>
</header>