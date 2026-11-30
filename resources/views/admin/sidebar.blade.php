<!-- Overlay Gelap untuk Layar Mobile/Tablet -->
<div
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-30 bg-brand-navy/60 lg:hidden"
    x-cloak
></div>

<!-- Sidebar Utama -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-brand-navy text-slate-300 flex flex-col transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 shrink-0"
>
    <!-- Brand Header -->
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <span class="font-mono font-bold text-xl tracking-tight text-white">
                CUAH<span class="text-brand-blue">D3V</span>
            </span>
            <span class="text-[10px] font-mono uppercase tracking-wider px-1.5 py-0.5 rounded bg-slate-800 text-slate-300">
                Admin
            </span>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto text-sm">
        <p class="px-3 mb-2 text-[11px] font-mono font-semibold uppercase tracking-wider text-slate-500">
            Menu Utama
        </p>

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Layanan Jasa -->
        <a href="{{ Route::has('admin.services.index') ? route('admin.services.index') : '#' }}"
           class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.services.*') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
            <span class="flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Layanan Jasa</span>
            </span>
            @if(!Route::has('admin.services.index'))
                <span class="text-[10px] font-mono text-slate-500">T5</span>
            @endif
        </a>

        <!-- Kategori -->
        <a href="{{ Route::has('admin.categories.index') ? route('admin.categories.index') : '#' }}"
           class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
            <span class="flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <span>Kategori</span>
            </span>
            @if(!Route::has('admin.categories.index'))
                <span class="text-[10px] font-mono text-slate-500">T5</span>
            @endif
        </a>

        <!-- Portofolio -->
        <a href="{{ Route::has('admin.portfolios.index') ? route('admin.portfolios.index') : '#' }}"
           class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.portfolios.*') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
            <span class="flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Portofolio</span>
            </span>
            @if(!Route::has('admin.portfolios.index'))
                <span class="text-[10px] font-mono text-slate-500">T6</span>
            @endif
        </a>

        <!-- Artikel -->
        <a href="{{ Route::has('admin.articles.index') ? route('admin.articles.index') : '#' }}"
           class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.articles.*') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
            <span class="flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                <span>Artikel &amp; Blog</span>
            </span>
            @if(!Route::has('admin.articles.index'))
                <span class="text-[10px] font-mono text-slate-500">T7</span>
            @endif
        </a>

        <!-- Pesan Masuk -->
        <a href="{{ Route::has('admin.messages.index') ? route('admin.messages.index') : '#' }}"
           class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.messages.*') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
            <span class="flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Pesan Masuk</span>
            </span>
            @if(($unreadMessagesCount ?? 0) > 0)
                <span class="px-2 py-0.5 text-[11px] font-mono font-semibold bg-brand-blue text-white rounded-full">
                    {{ $unreadMessagesCount }}
                </span>
            @elseif(!Route::has('admin.messages.index'))
                <span class="text-[10px] font-mono text-slate-500">T8</span>
            @endif
        </a>

        <div class="pt-4 mt-4 border-t border-slate-800">
            <p class="px-3 mb-2 text-[11px] font-mono font-semibold uppercase tracking-wider text-slate-500">
                Sistem
            </p>

            <!-- Pengaturan Website -->
            <a href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Pengaturan Website</span>
                </span>
                @if(!Route::has('admin.settings.index'))
                    <span class="text-[10px] font-mono text-slate-500">T10</span>
                @endif
            </a>

            <!-- Manajemen Admin -->
            <a href="{{ Route::has('admin.profile.edit') ? route('admin.profile.edit') : '#' }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-brand-blue text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Manajemen Admin</span>
                </span>
                @if(!Route::has('admin.profile.edit'))
                    <span class="text-[10px] font-mono text-slate-500">T10</span>
                @endif
            </a>
        </div>
    </nav>

    <!-- Logout Footer -->
    <div class="p-4 border-t border-slate-800">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>