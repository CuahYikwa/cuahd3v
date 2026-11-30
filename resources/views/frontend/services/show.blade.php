@extends('layouts.app')

@section('title', $service->title . ' — Layanan CUAHD3V')
@section('meta_description', $service->short_description)

@section('content')
    <section class="py-12 lg:py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('services.index') }}" class="text-xs font-mono text-slate-500 hover:text-brand-blue">
                    &larr; Kembali ke Semua Layanan
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                {{-- Konten Utama --}}
                <div class="lg:col-span-8 space-y-8">
                    <div>
                        <span class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">
                            {{ $service->category->code ? $service->category->code . ' — ' : '' }}{{ $service->category->name ?? 'Layanan' }}
                        </span>
                        <h1 class="mt-2 text-2xl sm:text-4xl font-extrabold text-brand-navy tracking-tight leading-tight">
                            {{ $service->title }}
                        </h1>
                    </div>

                    @if ($service->image)
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-full max-h-96 object-cover">
                        </div>
                    @endif

                    <div class="space-y-4">
                        <h2 class="text-lg font-bold text-brand-navy border-b border-slate-200 pb-2">Deskripsi Layanan</h2>
                        <div class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $service->description }}</div>
                    </div>

                    @if ($service->work_process)
                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-brand-navy border-b border-slate-200 pb-2">Tahapan Proses Pengerjaan</h2>
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $service->work_process }}</div>
                        </div>
                    @endif

                    @if ($service->additional_info)
                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-brand-navy border-b border-slate-200 pb-2">Informasi Tambahan</h2>
                            <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $service->additional_info }}</div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar Pemesanan --}}
                <aside class="lg:col-span-4">
                    <div class="sticky top-24 bg-slate-50 border border-slate-200 rounded-xl p-6 space-y-5">
                        <div>
                            <p class="font-mono text-xs uppercase text-slate-400">Estimasi Biaya</p>
                            <p class="mt-1 font-mono text-xl font-bold text-brand-navy">
                                {{ $service->price_label ?? 'Konsultasi Harga' }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-200 space-y-3">
                            <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya ingin konsultasi & memesan layanan: ' . $service->title) }}"
                               target="_blank"
                               rel="noopener"
                               class="w-full btn-accent py-3 text-center">
                                Konsultasi via WhatsApp
                            </a>

                            <a href="{{ route('contact', ['layanan' => $service->title]) }}"
                               class="w-full btn-outline py-2.5 text-center">
                                Kirim Pertanyaan via Form
                            </a>
                        </div>

                        <p class="text-xs text-slate-500 leading-relaxed">
                            Konsultasi awal gratis untuk mendiskusikan spesifikasi kebutuhan dan estimasi waktu pengerjaan.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection