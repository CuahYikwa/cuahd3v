@extends('layouts.app')

@section('title', 'Portofolio Proyek — CUAHD3V')
@section('meta_description', 'Kumpulan hasil proyek pengembangan website, sistem informasi, dan solusi digital yang telah dikerjakan oleh CUAHD3V.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-brand-blue">Karya &amp; Studi Kasus</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-brand-navy tracking-tight">Portofolio Proyek</h1>
            <p class="mt-3 text-base text-slate-600 max-w-2xl">
                Dokumentasi sistem informasi, website, dan solusi teknologi yang telah dirancang dan dibangun untuk berbagai kebutuhan klien.
            </p>

            {{-- Filter Kategori --}}
            <div class="mt-7 flex flex-wrap items-center gap-2">
                <a href="{{ route('portfolios.index') }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors {{ !$categorySlug ? 'bg-brand-navy text-white' : 'bg-white border border-slate-300 text-slate-700 hover:border-brand-blue' }}">
                    Semua Proyek
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('portfolios.index', ['kategori' => $cat->slug]) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $categorySlug === $cat->slug ? 'bg-brand-blue text-white' : 'bg-white border border-slate-300 text-slate-700 hover:border-brand-blue' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse ($portfolios as $project)
                    <article class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between hover:border-slate-400 transition-colors">
                        <div>
                            <a href="{{ route('portfolios.show', $project->slug) }}" class="block aspect-video bg-slate-100 overflow-hidden border-b border-slate-100">
                                @if ($project->thumbnail)
                                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-mono text-xs text-slate-400">
                                        CUAHD3V // PORTFOLIO
                                    </div>
                                @endif
                            </a>

                            <div class="p-6">
                                <div class="flex items-center justify-between gap-2 text-xs font-mono text-slate-500">
                                    <span class="text-brand-blue font-semibold">{{ $project->category->name ?? 'Proyek' }}</span>
                                    <span>{{ $project->project_date?->format('M Y') }}</span>
                                </div>

                                <h2 class="mt-2 text-lg font-bold text-brand-navy">
                                    <a href="{{ route('portfolios.show', $project->slug) }}" class="hover:text-brand-blue transition-colors">
                                        {{ $project->title }}
                                    </a>
                                </h2>

                                <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $project->short_description }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 space-y-4">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($project->technology_list as $tech)
                                    <span class="px-2 py-0.5 text-[11px] font-mono bg-slate-100 text-slate-700 rounded">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                <a href="{{ route('portfolios.show', $project->slug) }}" class="text-xs font-semibold text-brand-navy hover:text-brand-blue">
                                    Lihat Studi Kasus &rarr;
                                </a>
                                @if ($project->demo_url)
                                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="text-xs font-mono text-brand-blue hover:underline">
                                        Live Demo &nearr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-16 text-center text-sm text-slate-500">
                        Belum ada proyek portofolio pada kategori ini.
                    </div>
                @endforelse
            </div>

            @if ($portfolios->hasPages())
                <div class="mt-10">
                    {{ $portfolios->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection