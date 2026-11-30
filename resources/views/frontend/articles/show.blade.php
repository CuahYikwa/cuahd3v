@extends('layouts.app')

@section('title', $article->title . ' — CUAHD3V')
@section('meta_description', $article->excerpt)
@section('og_type', 'article')

@section('content')
    <article class="py-12 lg:py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('articles.index') }}" class="text-xs font-mono text-slate-500 hover:text-brand-blue">
                    &larr; Kembali ke Daftar Artikel
                </a>
            </div>

            <header class="border-b border-slate-200 pb-6">
                <div class="flex flex-wrap items-center gap-2 text-xs font-mono text-slate-500">
                    <span class="text-brand-blue font-semibold">{{ $article->category->name ?? 'Artikel' }}</span>
                    <span>&bull;</span>
                    <span>{{ $article->published_at?->format('d F Y') }}</span>
                    <span>&bull;</span>
                    <span>{{ number_format($article->views_count) }}x dibaca</span>
                </div>

                <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold text-brand-navy tracking-tight leading-tight">
                    {{ $article->title }}
                </h1>

                <p class="mt-4 text-xs text-slate-500">
                    Ditulis oleh <strong class="text-brand-navy">{{ $article->author->name ?? 'CUAHD3V Team' }}</strong>
                </p>
            </header>

            @if ($article->thumbnail)
                <div class="mt-8 rounded-xl overflow-hidden border border-slate-200">
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full max-h-96 object-cover">
                </div>
            @endif

            <div class="mt-8 text-base text-slate-800 leading-relaxed whitespace-pre-line">
                {{ $article->content }}
            </div>

            @if ($relatedArticles->count() > 0)
                <div class="mt-14 pt-8 border-t border-slate-200">
                    <h2 class="text-base font-bold text-brand-navy mb-4">Artikel Terkait Lainnya</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($relatedArticles as $rel)
                            <a href="{{ route('articles.show', $rel->slug) }}" class="block p-4 rounded-xl border border-slate-200 hover:border-brand-blue transition-colors">
                                <p class="font-mono text-[11px] text-slate-400">{{ $rel->published_at?->format('d M Y') }}</p>
                                <h3 class="mt-1 text-sm font-bold text-brand-navy line-clamp-2">{{ $rel->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
@endsection