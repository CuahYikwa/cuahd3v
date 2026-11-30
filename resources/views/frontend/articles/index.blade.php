@extends('layouts.app')

@section('title', 'Artikel & Tutorial — CUAHD3V')
@section('meta_description', 'Kumpulan artikel tutorial Laravel, tips perawatan komputer, pengembangan website, dan panduan penulisan akademik dari CUAHD3V.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-brand-blue">Blog &amp; Dokumentasi</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-brand-navy tracking-tight">Artikel &amp; Tutorial</h1>
            <p class="mt-3 text-base text-slate-600 max-w-2xl">
                Catatan teknis seputar pengembangan web Laravel, pemecahan masalah komputer, dan wawasan akademik.
            </p>

            {{-- Form Pencarian & Filter Kategori --}}
            <div class="mt-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('articles.index') }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors {{ !$categorySlug ? 'bg-brand-navy text-white' : 'bg-white border border-slate-300 text-slate-700 hover:border-brand-blue' }}">
                        Semua Topik
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('articles.index', ['kategori' => $cat->slug]) }}"
                           class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $categorySlug === $cat->slug ? 'bg-brand-blue text-white' : 'bg-white border border-slate-300 text-slate-700 hover:border-brand-blue' }}">
                            {{ $cat->name }} ({{ $cat->articles_count }})
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('articles.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-72">
                    @if($categorySlug)
                        <input type="hidden" name="kategori" value="{{ $categorySlug }}">
                    @endif
                    <input
                        type="text"
                        name="cari"
                        value="{{ $search }}"
                        placeholder="Cari artikel..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                    >
                    <button type="submit" class="btn-primary text-xs px-4 py-2.5">Cari</button>
                </form>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse ($articles as $article)
                    <article class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between hover:border-slate-400 transition-colors">
                        <div>
                            <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-video bg-slate-100 overflow-hidden border-b border-slate-100">
                                @if ($article->thumbnail)
                                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-mono text-xs text-slate-400">
                                        CUAHD3V // ARTICLE
                                    </div>
                                @endif
                            </a>

                            <div class="p-6">
                                <div class="flex items-center gap-2 text-xs font-mono text-slate-500">
                                    <span class="text-brand-blue font-semibold">{{ $article->category->name ?? 'Artikel' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $article->published_at?->format('d M Y') }}</span>
                                </div>

                                <h2 class="mt-2.5 text-lg font-bold text-brand-navy leading-snug">
                                    <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-brand-blue transition-colors">
                                        {{ $article->title }}
                                    </a>
                                </h2>

                                <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $article->excerpt }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Oleh {{ $article->author->name ?? 'Admin' }}</span>
                            <a href="{{ route('articles.show', $article->slug) }}" class="font-semibold text-brand-navy hover:text-brand-blue">
                                Baca &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-16 text-center text-sm text-slate-500">
                        Tidak ada artikel yang sesuai dengan pencarian Anda.
                    </div>
                @endforelse
            </div>

            @if ($articles->hasPages())
                <div class="mt-10">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection