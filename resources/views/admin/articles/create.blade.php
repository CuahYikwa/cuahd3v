@extends('layouts.admin')

@section('title', 'Tulis Artikel')
@section('page_title', 'Tulis Artikel Baru')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">Judul Artikel <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Cara Optimasi Query Eloquent di Laravel 11"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                    @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="article_category_id" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Artikel <span class="text-rose-500">*</span></label>
                    <select id="article_category_id" name="article_category_id" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('article_category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('article_category_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-medium text-slate-700 mb-1.5">Ringkasan Artikel / Excerpt (Opsional)</label>
                <textarea id="excerpt" name="excerpt" rows="2" placeholder="Kosongkan jika ingin dibuat otomatis dari paragraf pembuka artikel..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('excerpt') }}</textarea>
                @error('excerpt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-slate-700 mb-1.5">Isi Artikel <span class="text-rose-500">*</span></label>
                <textarea id="content" name="content" rows="12" required placeholder="Tuliskan pembahasan artikel, langkah tutorial, atau penjelasan teknis secara terstruktur..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm leading-relaxed focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('content') }}</textarea>
                @error('content') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2 border-t border-slate-100">
                <div>
                    <label for="thumbnail" class="block text-sm font-medium text-slate-700 mb-1.5">Thumbnail Artikel (Maks 2MB)</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-brand-navy hover:file:bg-slate-200">
                    @error('thumbnail') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Publikasi</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published (Terbitkan)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Simpan Konsep)</option>
                    </select>
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Publikasi</label>
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('published_at') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.articles.index') }}" class="btn-outline text-xs px-4 py-2.5">Batal</a>
                <button type="submit" class="btn-primary text-xs px-5 py-2.5">Simpan Artikel</button>
            </div>
        </form>
    </div>
</div>
@endsection