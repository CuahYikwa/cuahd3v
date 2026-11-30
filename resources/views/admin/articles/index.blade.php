@extends('layouts.admin')

@section('title', 'Artikel & Blog')
@section('page_title', 'Manajemen Artikel & Blog')

@section('content')
<div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }">
    {{-- Toolbar & Filter --}}
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form action="{{ route('admin.articles.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari judul artikel..."
                class="w-full sm:w-60 rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
            >

            <select name="category_id" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                <option value="">Semua Status</option>
                <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>

            <button type="submit" class="btn-outline px-3.5 py-2 text-xs">Cari</button>

            @if($search || $categoryId || $status)
                <a href="{{ route('admin.articles.index') }}" class="text-xs text-slate-500 hover:text-brand-navy px-2">Reset</a>
            @endif
        </form>

        <div class="flex items-center gap-2.5 self-start lg:self-auto">
            <a href="{{ route('admin.article-categories.index') }}" class="btn-outline text-xs px-3.5 py-2.5">
                Kategori Artikel
            </a>
            <a href="{{ route('admin.articles.create') }}" class="btn-primary text-xs px-4 py-2.5">
                + Tulis Artikel
            </a>
        </div>
    </div>

    {{-- Tabel Artikel --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">Artikel</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Penulis &amp; Tanggal</th>
                        <th class="py-3.5 px-4">Views</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($articles as $article)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if($article->thumbnail)
                                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center font-mono text-[10px] text-slate-400 shrink-0">
                                            DOC
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-brand-navy truncate max-w-sm">{{ $article->title }}</p>
                                        <p class="text-xs text-slate-500 truncate max-w-md mt-0.5">{{ $article->excerpt }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium text-brand-blue">
                                {{ $article->category->name ?? 'Umum' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <p class="font-medium text-brand-navy">{{ $article->author->name ?? 'Admin' }}</p>
                                <p class="font-mono text-[11px] text-slate-400 mt-0.5">
                                    {{ $article->published_at ? $article->published_at->format('d M Y, H:i') : 'Belum terbit' }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-600">
                                {{ number_format($article->views_count) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 text-[11px] font-mono rounded {{ $article->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $article->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                       class="px-2.5 py-1 text-xs font-medium text-brand-navy bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="deleteModal = true; deleteUrl = '{{ route('admin.articles.destroy', $article) }}'; deleteName = '{{ addslashes($article->title) }}'"
                                        class="px-2.5 py-1 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-md transition-colors"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-slate-500">
                                Belum ada artikel yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $articles->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
        <div @click.away="deleteModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-slate-200 shadow-lg">
            <h3 class="text-base font-bold text-brand-navy">Konfirmasi Hapus Artikel</h3>
            <p class="mt-2 text-sm text-slate-600">
                Apakah Anda yakin ingin menghapus artikel <strong x-text="deleteName"></strong>? Data dan thumbnail akan dihapus permanen.
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="deleteModal = false" class="btn-outline text-xs px-4 py-2">Batal</button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-lg transition-colors">
                        Ya, Hapus Artikel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection