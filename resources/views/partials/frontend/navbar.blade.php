<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between">
            {{-- Logo Tipografi Minimalis --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <span class="w-2.5 h-2.5 rounded-sm bg-brand-blue group-hover:bg-brand-navy transition-colors"></span>
                <span class="font-mono font-bold text-xl tracking-tight text-brand-navy">
                    {{ \App\Models\Setting::getValue('site_name', 'CUAHD3V') }}
                </span>
            </a>

            {{-- Navigasi Desktop --}}
            <nav class="hidden md:flex items-center gap-7 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="transition-colors {{ request()->routeIs('home') ? 'text-brand-blue font-semibold' : 'text-slate-600 hover:text-brand-navy' }}">
                    Beranda
                </a>
                <a href="{{ route('about') }}"
                   class="transition-colors {{ request()->routeIs('about') ? 'text-brand-blue font-semibold' : 'text-slate-600 hover:text-brand-navy' }}">
                    Tentang
                </a>
                <a href="{{ route('services.index') }}"
                   class="transition-colors {{ request()->routeIs('services.*') ? 'text-brand-blue font-semibold' : 'text-slate-600 hover:text-brand-navy' }}">
                    Layanan
                </a>
                <a href="{{ route('portfolios.index') }}"
                   class="transition-colors {{ request()->routeIs('portfolios.*') ? 'text-brand-blue font-semibold' : 'text-slate-600 hover:text-brand-navy' }}">
                    Portofolio
                </a>
                <a href="{{ route('articles.index') }}"
                   class="transition-colors {{ request()->routeIs('articles.*') ? 'text-brand-blue font-semibold' : 'text-slate-600 hover:text-brand-navy' }}">
                    Artikel
                </a>
                <a href="{{ route('contact') }}"
                   class="transition-colors {{ request()->routeIs('contact') ? 'text-brand-blue font-semibold' : 'text-slate-600 hover:text-brand-navy' }}">
                    Kontak
                </a>
            </nav>

            {{-- CTA Desktop --}}
            <div class="hidden md:flex items-center gap-3">
                <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya ingin berkonsultasi mengenai layanan Anda.') }}"
                   target="_blank"
                   rel="noopener"
                   class="btn-primary text-xs px-4 py-2">
                    Konsultasi WA
                </a>
            </div>

            {{-- Tombol Mobile Menu --}}
            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-brand-navy focus:outline-none"
                aria-label="Menu Navigasi"
            >
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Navigasi Mobile Dropdown --}}
    <div x-show="mobileMenuOpen" x-transition class="md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5 space-y-1" x-cloak>
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-slate-100 text-brand-blue font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
        <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('about') ? 'bg-slate-100 text-brand-blue font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Tentang</a>
        <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('services.*') ? 'bg-slate-100 text-brand-blue font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Layanan</a>
        <a href="{{ route('portfolios.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('portfolios.*') ? 'bg-slate-100 text-brand-blue font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Portofolio</a>
        <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('articles.*') ? 'bg-slate-100 text-brand-blue font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Artikel</a>
        <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('contact') ? 'bg-slate-100 text-brand-blue font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Kontak</a>

        <div class="pt-3 mt-2 border-t border-slate-100">
            <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya ingin berkonsultasi mengenai layanan Anda.') }}"
               target="_blank"
               rel="noopener"
               class="w-full btn-primary text-xs py-2.5">
                Konsultasi via WhatsApp
            </a>
        </div>
    </div>
</header>
