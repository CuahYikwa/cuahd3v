@extends('layouts.app')

@section('title', 'CUAHD3V — Digital Services & Creative Solutions')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-brand-blue mb-4">
                    {{ \App\Models\Setting::getValue('site_tagline', 'DIGITAL SERVICES & CREATIVE SOLUTIONS') }}
                </p>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-brand-navy leading-[1.15]">
                    {{ \App\Models\Setting::getValue('hero_headline', 'Solusi Digital, Akademik & Teknologi untuk Kebutuhan Anda.') }}
                </h1>

                <p class="mt-6 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    {{ \App\Models\Setting::getValue('hero_subheadline', 'Kami membantu individu, mahasiswa, organisasi, dan bisnis dalam mengembangkan kebutuhan teknologi, layanan komputer, serta kebutuhan akademik dengan hasil yang rapi, profesional, dan sesuai kebutuhan.') }}
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <a href="{{ route('services.index') }}" class="btn-primary px-6 py-3">
                        Jelajahi Layanan
                    </a>
                    <a href="{{ route('contact') }}" class="btn-outline px-6 py-3">
                        Hubungi Kami
                    </a>
                </div>
            </div>

            {{-- Ringkasan 5 Bidang Layanan --}}
            <div class="mt-16 pt-10 border-t border-slate-200 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach ($categories as $cat)
                    <a href="{{ route('services.index') }}#kategori-{{ $cat->slug }}" class="group block">
                        <span class="font-mono text-xs font-semibold text-brand-blue">{{ $cat->code ?? '0' . $loop->iteration }}</span>
                        <h2 class="mt-1 text-sm font-bold text-brand-navy group-hover:text-brand-blue transition-colors">
                            {{ $cat->name }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $cat->published_services_count }} layanan tersedia</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. KEUNGGULAN LAYANAN --}}
    <section class="bg-slate-50 border-b border-slate-200 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">Standar Kerja</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-brand-navy">Mengapa Bekerja Sama dengan CUAHD3V</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="border-l-2 border-brand-navy pl-5">
                    <span class="font-mono text-xs text-slate-400">01 / TERSTRUKTUR</span>
                    <h3 class="mt-2 text-base font-bold text-brand-navy">Pengerjaan Rapi &amp; Terdokumentasi</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Setiap sistem web, perbaikan perangkat, maupun pendampingan dokumen dikerjakan dengan alur yang jelas sehingga mudah dipahami dan digunakan kembali.
                    </p>
                </div>

                <div class="border-l-2 border-brand-blue pl-5">
                    <span class="font-mono text-xs text-slate-400">02 / KOMUNIKATIF</span>
                    <h3 class="mt-2 text-base font-bold text-brand-navy">Konsultasi Langsung &amp; Transparan</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Diskusi kebutuhan dilakukan secara langsung sebelum pengerjaan dimulai agar spesifikasi, estimasi waktu, dan biaya sesuai dengan anggaran Anda.
                    </p>
                </div>

                <div class="border-l-2 border-brand-navy pl-5">
                    <span class="font-mono text-xs text-slate-400">03 / BERINTEGRITAS</span>
                    <h3 class="mt-2 text-base font-bold text-brand-navy">Menjunjung Etika &amp; Keamanan</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Kerahasiaan data klien terjaga penuh, serta layanan akademik difokuskan pada bimbingan teknis, pengolahan data, dan perapian struktur penulisan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. LAYANAN UNGGULAN (DARI DATABASE) --}}
    <section class="py-16 lg:py-24 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                <div>
                    <p class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">Layanan Utama</p>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-brand-navy">Layanan Unggulan Kami</h2>
                </div>
                <a href="{{ route('services.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blueHover">
                    Lihat Semua Layanan &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredServices as $service)
                    <article class="flex flex-col justify-between bg-white border border-slate-200 rounded-xl p-6 hover:border-slate-400 transition-colors">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs font-mono text-slate-500 mb-3">
                                <span class="text-brand-blue font-semibold">{{ $service->category->name ?? 'Layanan' }}</span>
                                <span>{{ $service->price_label ?? 'Konsultasi' }}</span>
                            </div>

                            <h3 class="text-lg font-bold text-brand-navy leading-snug">
                                <a href="{{ route('services.show', $service->slug) }}" class="hover:text-brand-blue transition-colors">
                                    {{ $service->title }}
                                </a>
                            </h3>

                            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                                {{ $service->short_description }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <a href="{{ route('services.show', $service->slug) }}" class="text-xs font-semibold text-brand-navy hover:text-brand-blue">
                                Detail Layanan &rarr;
                            </a>
                            <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya tertarik dengan layanan: ' . $service->title) }}"
                               target="_blank"
                               rel="noopener"
                               class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                                Pesan via WA
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. PROYEK TERBARU (PORTOFOLIO) --}}
    @if ($latestPortfolios->count() > 0)
        <section class="bg-slate-50 py-16 lg:py-24 border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                    <div>
                        <p class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">Studi Kasus &amp; Karya</p>
                        <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-brand-navy">Proyek Terbaru</h2>
                    </div>
                    <a href="{{ route('portfolios.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blueHover">
                        Semua Portofolio &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($latestPortfolios as $project)
                        <article class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between hover:border-slate-400 transition-colors">
                            <div>
                                <a href="{{ route('portfolios.show', $project->slug) }}" class="block aspect-video bg-slate-100 overflow-hidden border-b border-slate-100">
                                    @if ($project->thumbnail)
                                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center font-mono text-xs text-slate-400">
                                            CUAHD3V // PROJECT
                                        </div>
                                    @endif
                                </a>

                                <div class="p-6">
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-brand-blue">
                                        {{ $project->category->name ?? 'Proyek Digital' }}
                                    </p>
                                    <h3 class="mt-1.5 text-lg font-bold text-brand-navy">
                                        <a href="{{ route('portfolios.show', $project->slug) }}" class="hover:text-brand-blue transition-colors">
                                            {{ $project->title }}
                                        </a>
                                    </h3>
                                    <p class="mt-2.5 text-sm text-slate-600 line-clamp-2">
                                        {{ $project->short_description }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 pb-6">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($project->technology_list as $tech)
                                        <span class="px-2 py-0.5 text-[11px] font-mono bg-slate-100 text-slate-700 rounded">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. ARTIKEL TERBARU --}}
    @if ($latestArticles->count() > 0)
        <section class="py-16 lg:py-24 border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                    <div>
                        <p class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">Wawasan &amp; Tutorial</p>
                        <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-brand-navy">Artikel Terbaru</h2>
                    </div>
                    <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-blueHover">
                        Baca Semua Artikel &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($latestArticles as $article)
                        <article class="bg-white border border-slate-200 rounded-xl p-6 flex flex-col justify-between hover:border-slate-400 transition-colors">
                            <div>
                                <div class="flex items-center gap-2 text-xs font-mono text-slate-500">
                                    <span class="text-brand-blue font-semibold">{{ $article->category->name ?? 'Artikel' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $article->published_at?->format('d M Y') }}</span>
                                </div>

                                <h3 class="mt-3 text-lg font-bold text-brand-navy leading-snug">
                                    <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-brand-blue transition-colors">
                                        {{ $article->title }}
                                    </a>
                                </h3>

                                <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $article->excerpt }}
                                </p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100">
                                <a href="{{ route('articles.show', $article->slug) }}" class="text-xs font-semibold text-brand-navy hover:text-brand-blue">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. CALL TO ACTION --}}
    <section class="bg-brand-navy text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-2xl">
                <p class="font-mono text-xs uppercase tracking-widest text-brand-blue">Mulai Diskusi</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight">
                    Punya Kebutuhan Website, Perbaikan Komputer, atau Pendampingan Akademik?
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-300">
                    Konsultasikan kebutuhan Anda secara langsung untuk mendapatkan solusi teknis yang tepat dan terukur.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-4 shrink-0">
                <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya ingin konsultasi terkait proyek/layanan.') }}"
                   target="_blank"
                   rel="noopener"
                   class="btn-accent px-6 py-3">
                    Chat via WhatsApp
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white border border-slate-600 hover:bg-slate-800 rounded-lg transition-colors">
                    Kirim Pesan Form
                </a>
            </div>
        </div>
    </section>
@endsection