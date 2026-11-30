@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page_title', 'Ringkasan Dashboard')

@section('content')
    {{-- Header Sambutan --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-brand-navy">Halo, {{ Auth::user()->name }}</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Pantau statistik layanan, portofolio, artikel, dan pesan pelanggan CUAHD3V.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ Route::has('admin.services.create') ? route('admin.services.create') : '#' }}" class="btn-primary text-xs px-4 py-2">
                + Tambah Layanan
            </a>
            <a href="{{ Route::has('admin.portfolios.create') ? route('admin.portfolios.create') : '#' }}" class="btn-outline text-xs px-4 py-2">
                + Tambah Portofolio
            </a>
        </div>
    </div>

    {{-- Grid Statistik 6 Kartu --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Total Layanan</p>
            <p class="mt-2 text-2xl font-bold font-mono text-brand-navy">{{ $stats['services'] }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Kategori</p>
            <p class="mt-2 text-2xl font-bold font-mono text-brand-navy">{{ $stats['categories'] }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Portofolio</p>
            <p class="mt-2 text-2xl font-bold font-mono text-brand-navy">{{ $stats['portfolios'] }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Artikel</p>
            <p class="mt-2 text-2xl font-bold font-mono text-brand-navy">{{ $stats['articles'] }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-xs font-medium text-slate-500">Total Pesan</p>
            <p class="mt-2 text-2xl font-bold font-mono text-brand-navy">{{ $stats['messages_total'] }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl border {{ $stats['messages_unread'] > 0 ? 'border-brand-blue/50 bg-blue-50/30' : 'border-slate-200' }}">
            <p class="text-xs font-medium {{ $stats['messages_unread'] > 0 ? 'text-brand-blue' : 'text-slate-500' }}">Pesan Belum Dibaca</p>
            <p class="mt-2 text-2xl font-bold font-mono {{ $stats['messages_unread'] > 0 ? 'text-brand-blue' : 'text-brand-navy' }}">
                {{ $stats['messages_unread'] }}
            </p>
        </div>
    </div>

    {{-- Dua Kolom Data Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Pesan Pelanggan Terbaru --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-brand-navy">Pesan Pelanggan Terbaru</h3>
                @if(Route::has('admin.messages.index'))
                    <a href="{{ route('admin.messages.index') }}" class="text-xs font-medium text-brand-blue hover:underline">
                        Lihat Semua
                    </a>
                @endif
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentMessages as $msg)
                    <div class="px-5 py-3.5 flex items-start justify-between gap-4 hover:bg-slate-50/70">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-semibold text-brand-navy truncate">{{ $msg->name }}</p>
                                @if ($msg->status === 'unread')
                                    <span class="px-1.5 py-0.5 text-[10px] font-mono font-semibold rounded bg-blue-100 text-brand-blue">
                                        BARU
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 truncate mt-0.5">{{ $msg->subject }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $msg->created_at->diffForHumans() }}</p>
                        </div>
                        <a
                            href="{{ $msg->whatsapp_url }}"
                            target="_blank"
                            rel="noopener"
                            class="shrink-0 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-md transition-colors"
                        >
                            WhatsApp
                        </a>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        Belum ada pesan masuk dari pengunjung.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Ringkasan Layanan Terbaru --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-brand-navy">Layanan Jasa Terbaru</h3>
                @if(Route::has('admin.services.index'))
                    <a href="{{ route('admin.services.index') }}" class="text-xs font-medium text-brand-blue hover:underline">
                        Kelola Layanan
                    </a>
                @endif
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentServices as $service)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50/70">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-brand-navy truncate">{{ $service->title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $service->category->name ?? 'Tanpa Kategori' }}
                                &bull;
                                <span class="font-mono">{{ $service->price_label ?? 'Konsultasi' }}</span>
                            </p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 text-[11px] font-mono rounded {{ $service->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $service->status }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        Belum ada data layanan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection