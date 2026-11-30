@extends('layouts.app')

@section('title', 'Layanan Jasa — CUAHD3V')
@section('meta_description', 'Daftar lengkap layanan teknologi & komputer, website development, sistem informasi, pendampingan akademik, dan desain digital dari CUAHD3V.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-brand-blue">Katalog Layanan</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-brand-navy tracking-tight">Layanan Jasa CUAHD3V</h1>
            <p class="mt-3 text-base text-slate-600 max-w-2xl">
                Pilih layanan sesuai kebutuhan teknologi, pengembangan web, pendampingan akademik, maupun desain digital Anda.
            </p>

            {{-- Navigasi Lompat Kategori --}}
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach ($categories as $cat)
                    <a href="#kategori-{{ $cat->slug }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-mono font-medium bg-white border border-slate-300 text-brand-navy hover:border-brand-blue hover:text-brand-blue transition-colors">
                        {{ $cat->code ? $cat->code . ' — ' : '' }}{{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            @foreach ($categories as $category)
                <div id="kategori-{{ $category->slug }}" class="scroll-mt-24">
                    <div class="border-b border-slate-200 pb-4 mb-8">
                        <span class="font-mono text-xs font-bold uppercase tracking-widest text-brand-blue">
                            {{ $category->code ?? '0' . $loop->iteration }} — KATEGORI LAYANAN
                        </span>
                        <h2 class="mt-1 text-2xl font-bold text-brand-navy">{{ $category->name }}</h2>
                        @if ($category->description)
                            <p class="mt-2 text-sm text-slate-600 max-w-3xl">{{ $category->description }}</p>
                        @endif
                    </div>

                    @if ($category->publishedServices->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($category->publishedServices as $service)
                                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between hover:border-slate-400 transition-colors">
                                    <div>
                                        @if ($service->image)
                                            <a href="{{ route('services.show', $service->slug) }}" class="block aspect-video bg-slate-100 overflow-hidden border-b border-slate-100">
                                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" loading="lazy" class="w-full h-full object-cover">
                                            </a>
                                        @endif

                                        <div class="p-6">
                                            <div class="flex items-center justify-between gap-2 mb-2">
                                                <span class="font-mono text-xs font-semibold text-brand-blue">
                                                    {{ $service->price_label ?? 'Konsultasi Harga' }}
                                                </span>
                                                @if ($service->is_featured)
                                                    <span class="px-2 py-0.5 text-[10px] font-mono rounded bg-slate-100 text-slate-700">Unggulan</span>
                                                @endif
                                            </div>

                                            <h3 class="text-lg font-bold text-brand-navy leading-snug">
                                                <a href="{{ route('services.show', $service->slug) }}" class="hover:text-brand-blue transition-colors">
                                                    {{ $service->title }}
                                                </a>
                                            </h3>

                                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">
                                                {{ $service->short_description }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-3">
                                        <a href="{{ route('services.show', $service->slug) }}" class="btn-outline text-xs px-3.5 py-2">
                                            Detail Layanan
                                        </a>
                                        <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya ingin memesan/konsultasi layanan: ' . $service->title) }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="btn-primary text-xs px-3.5 py-2">
                                            Pesan Jasa (WA)
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">Belum ada layanan yang dipublikasikan pada kategori ini.</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endsection