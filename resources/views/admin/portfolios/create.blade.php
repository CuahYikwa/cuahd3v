@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('page_title', 'Tambah Proyek Portofolio')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
        <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Proyek <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Sistem Informasi Akademik Kampus"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                    @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Proyek</label>
                    <select id="category_id" name="category_id"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->code ? $category->code . ' — ' : '' }}{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="client_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Klien / Instansi</label>
                    <input type="text" id="client_name" name="client_name" value="{{ old('client_name') }}" placeholder="Contoh: SD Inpres / UMKM Lokal"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                    @error('client_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="project_date" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Pengerjaan</label>
                    <input type="date" id="project_date" name="project_date" value="{{ old('project_date', date('Y-m-d')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('project_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="demo_url" class="block text-sm font-medium text-slate-700 mb-1.5">Link Live Demo (Opsional)</label>
                    <input type="url" id="demo_url" name="demo_url" value="{{ old('demo_url') }}" placeholder="https://demo.cuahd3v.test"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('demo_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="technologies" class="block text-sm font-medium text-slate-700 mb-1.5">Teknologi yang Digunakan <span class="text-rose-500">*</span></label>
                <input type="text" id="technologies" name="technologies" value="{{ old('technologies') }}" required placeholder="Pisahkan dengan koma, contoh: Laravel 11, Tailwind CSS, MySQL, Alpine.js"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                @error('technologies') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="short_description" class="block text-sm font-medium text-slate-700 mb-1.5">Ringkasan Proyek <span class="text-rose-500">*</span></label>
                <textarea id="short_description" name="short_description" rows="2" required placeholder="Ringkasan singkat tujuan dan hasil proyek..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('short_description') }}</textarea>
                @error('short_description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Lengkap Studi Kasus / Proyek <span class="text-rose-500">*</span></label>
                <textarea id="description" name="description" rows="5" required placeholder="Uraikan latar belakang kebutuhan, solusi teknis yang dibangun, dan fitur utama proyek..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
                <div>
                    <label for="thumbnail" class="block text-sm font-medium text-slate-700 mb-1.5">Thumbnail Utama Proyek (Maks 2MB)</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-brand-navy hover:file:bg-slate-200">
                    @error('thumbnail') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="images" class="block text-sm font-medium text-slate-700 mb-1.5">Galeri Screenshot Tambahan (Bisa pilih banyak)</label>
                    <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-brand-navy hover:file:bg-slate-200">
                    <p class="mt-1 text-[11px] text-slate-400">Maksimal 10 file sekaligus (JPG/PNG/WEBP, maks 2MB per file).</p>
                    @error('images') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @error('images.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center pt-2 border-t border-slate-100">
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Publikasi</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published (Tampil di Portofolio)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                    </select>
                </div>

                <div class="pt-5">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="rounded border-slate-300 text-brand-blue focus:ring-brand-blue">
                        <span class="text-sm font-medium text-slate-700">Jadikan Proyek Unggulan di Beranda</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.portfolios.index') }}" class="btn-outline text-xs px-4 py-2.5">Batal</a>
                <button type="submit" class="btn-primary text-xs px-5 py-2.5">Simpan Portofolio</button>
            </div>
        </form>
    </div>
</div>
@endsection