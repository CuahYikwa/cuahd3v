<footer class="bg-brand-navy text-slate-300 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            {{-- Kolom 1: Brand --}}
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-sm bg-brand-blue"></span>
                    <span class="font-mono font-bold text-xl tracking-tight text-white">
                        {{ \App\Models\Setting::getValue('site_name', 'CUAHD3V') }}
                    </span>
                </a>
                <p class="mt-2 font-mono text-[11px] uppercase tracking-wider text-brand-blue">
                    {{ \App\Models\Setting::getValue('site_tagline', 'DIGITAL SERVICES & CREATIVE SOLUTIONS') }}
                </p>
                <p class="mt-4 text-sm text-slate-400 leading-relaxed">
                    {{ \App\Models\Setting::getValue('footer_text', 'Solusi Digital, Akademik & Teknologi untuk individu, mahasiswa, organisasi, dan bisnis.') }}
                </p>
            </div>

            {{-- Kolom 2: Navigasi --}}
            <div>
                <h3 class="font-mono text-xs font-semibold uppercase tracking-wider text-white mb-4">Navigasi</h3>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-white transition-colors">Layanan Jasa</a></li>
                    <li><a href="{{ route('portfolios.index') }}" class="hover:text-white transition-colors">Portofolio Proyek</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-white transition-colors">Artikel &amp; Tutorial</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Bidang Layanan --}}
            <div>
                <h3 class="font-mono text-xs font-semibold uppercase tracking-wider text-white mb-4">Bidang Layanan</h3>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    @foreach (\App\Models\Category::where('is_active', true)->orderBy('sort_order')->get() as $footerCat)
                        <li>
                            <a href="{{ route('services.index') }}#kategori-{{ $footerCat->slug }}" class="hover:text-white transition-colors">
                                {{ $footerCat->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kolom 4: Kontak & Sosial --}}
            <div>
                <h3 class="font-mono text-xs font-semibold uppercase tracking-wider text-white mb-4">Kontak Resmi</h3>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li>
                        <span class="block text-xs font-mono text-slate-500">Email:</span>
                        <a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'hello@cuahd3v.test') }}" class="text-slate-200 hover:text-brand-blue transition-colors">
                            {{ \App\Models\Setting::getValue('contact_email', 'hello@cuahd3v.test') }}
                        </a>
                    </li>
                    <li>
                        <span class="block text-xs font-mono text-slate-500">WhatsApp:</span>
                        <a href="https://wa.me/{{ $globalWaNumber }}" target="_blank" rel="noopener" class="font-mono text-slate-200 hover:text-brand-blue transition-colors">
                            +{{ $globalWaNumber }}
                        </a>
                    </li>
                    <li>
                        <span class="block text-xs font-mono text-slate-500">Lokasi:</span>
                        <span>{{ \App\Models\Setting::getValue('contact_address', 'Kota Jayapura, Papua, Indonesia') }}</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Baris Paling Bawah Footer --}}
        <div class="mt-12 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ \App\Models\Setting::getValue('site_name', 'CUAHD3V') }}. Seluruh hak cipta dilindungi.</p>

            <div class="flex flex-wrap items-center gap-4">
                @if($gh = \App\Models\Setting::getValue('social_github'))
                    <a href="{{ $gh }}" target="_blank" rel="noopener" class="hover:text-slate-300 transition-colors">GitHub</a>
                @endif
                @if($ig = \App\Models\Setting::getValue('social_instagram'))
                    <a href="{{ $ig }}" target="_blank" rel="noopener" class="hover:text-slate-300 transition-colors">Instagram</a>
                @endif
                @if($li = \App\Models\Setting::getValue('social_linkedin'))
                    <a href="{{ $li }}" target="_blank" rel="noopener" class="hover:text-slate-300 transition-colors">LinkedIn</a>
                @endif

                {{-- Button Admin Login / Dashboard --}}
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-blue text-white font-mono text-xs font-medium hover:bg-blue-600 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('admin.login') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 text-slate-200 font-mono text-xs font-medium hover:border-brand-blue hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5 text-brand-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Admin Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</footer>
