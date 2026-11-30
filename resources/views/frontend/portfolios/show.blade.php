@extends('layouts.app')

@section('title', $portfolio->title . ' — Portofolio CUAHD3V')
@section('meta_description', $portfolio->short_description)

@section('content')
    <section class="py-12 lg:py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('portfolios.index') }}" class="text-xs font-mono text-slate-500 hover:text-brand-blue">
                    &larr; Kembali ke Portofolio
                </a>
            </div>

            <div class="border-b border-slate-200 pb-8">
                <span class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">
                    {{ $portfolio->category->name ?? 'Studi Kasus Proyek' }}
                </span>
                <h1 class="mt-2 text-2xl sm:text-4xl font-extrabold text-brand-navy tracking-tight">
                    {{ $portfolio->title }}
                </h1>

                <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div>
                        <span class="font-mono text-slate-400 uppercase block">Klien / Instansi</span>
                        <span class="font-semibold text-brand-navy text-sm mt-0.5 block">{{ $portfolio->client_name ?? 'Proyek Mandiri' }}</span>
                    </div>
                    <div>
                        <span class="font-mono text-slate-400 uppercase block">Tanggal Selesai</span>
                        <span class="font-mono font-semibold text-brand-navy text-sm mt-0.5 block">{{ $portfolio->project_date?->format('d M Y') ?? '—' }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="font-mono text-slate-400 uppercase block">Tech Stack</span>
                        <span class="font-mono font-medium text-brand-blue text-sm mt-0.5 block">{{ $portfolio->technologies }}</span>
                    </div>
                </div>
            </div>

            @if ($portfolio->thumbnail)
                <div class="mt-8 rounded-xl overflow-hidden border border-slate-200">
                    <img src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="{{ $portfolio->title }}" class="w-full max-h-[500px] object-cover">
                </div>
            @endif

            <div class="mt-10 space-y-4">
                <h2 class="text-xl font-bold text-brand-navy">Gambaran &amp; Solusi Teknis Proyek</h2>
                <div class="text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $portfolio->description }}</div>
            </div>

            @if ($portfolio->images->count() > 0)
                <div class="mt-12 pt-8 border-t border-slate-200">
                    <h2 class="text-lg font-bold text-brand-navy mb-5">Dokumentasi &amp; Tampilan Antarmuka</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach ($portfolio->images as $img)
                            <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $portfolio->title }}" loading="lazy" class="w-full h-64 object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-12 pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                @if ($portfolio->demo_url)
                    <a href="{{ $portfolio->demo_url }}" target="_blank" rel="noopener" class="btn-outline px-5 py-2.5">
                        Kunjungi Live Demo &nearr;
                    </a>
                @endif

                <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya tertarik membuat proyek serupa dengan: ' . $portfolio->title) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn-primary px-6 py-2.5">
                    Diskusikan Proyek Serupa via WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection