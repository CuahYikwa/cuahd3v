@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page_title', 'Tambah Layanan Jasa')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Layanan <span class="text-rose-500">*</span></label>
                    <select id="category_id" name="category_id" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->code ? $category->code . ' — ' : '' }}{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Layanan <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pembuatan Website Company Profile"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                    @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Singkat (Ringkasan Kartu) <span class="text-rose-500">*</span></label>
                <textarea id="short_description" name="short_description" rows="2" required placeholder="Ringkasan maksimal 2 kalimat yang tampil pada daftar layanan..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('short_description') }}</textarea>
                @error('short_description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Lengkap Layanan <span class="text-rose-500">*</span></label>
                <textarea id="description" name="description" rows="5" required placeholder="Jelaskan detail cakupan layanan, manfaat, dan spesifikasi hasil pengerjaan..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="price_label" class="block text-sm font-medium text-slate-700 mb-1.5">Label Harga (Tampil di Publik)</label>
                    <input type="text" id="price_label" name="price_label" value="{{ old('price_label', 'Konsultasi Harga') }}" placeholder="Contoh: Mulai Rp 150.000 atau Konsultasi Harga"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                    @error('price_label') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price_numeric" class="block text-sm font-medium text-slate-700 mb-1.5">Nominal Angka (Opsional)</label>
                    <input type="number" id="price_numeric" name="price_numeric" value="{{ old('price_numeric') }}" min="0" step="1000" placeholder="Contoh: 150000"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                    @error('price_numeric') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="work_process" class="block text-sm font-medium text-slate-700 mb-1.5">Tahapan Proses Pengerjaan</label>
                    <textarea id="work_process" name="work_process" rows="4" placeholder="1. Konsultasi kebutuhan&#10;2. Pengerjaan & review&#10;3. Serah terima hasil"
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('work_process') }}</textarea>
                    @error('work_process') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="additional_info" class="block text-sm font-medium text-slate-700 mb-1.5">Informasi Tambahan / Ketentuan</label>
                    <textarea id="additional_info" name="additional_info" rows="4" placeholder="Catatan garansi revisi, estimasi durasi pengerjaan, atau persyaratan file dari klien..."
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('additional_info') }}</textarea>
                    @error('additional_info') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2 border-t border-slate-100">
                <div>
                    <label for="image" class="block text-sm font-medium text-slate-700 mb-1.5">Gambar / Thumbnail (Maks 2MB)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-brand-navy hover:file:bg-slate-200">
                    @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Publikasi</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published (Tampil)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                    </select>
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-slate-700 mb-1.5">Urutan Tampilan</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                </div>
            </div>

            <div>
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                           class="rounded border-slate-300 text-brand-blue focus:ring-brand-blue">
                    <span class="text-sm font-medium text-slate-700">Tampilkan sebagai Layanan Unggulan di Beranda</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.services.index') }}" class="btn-outline text-xs px-4 py-2.5">Batal</a>
                <button type="submit" class="btn-primary text-xs px-5 py-2.5">Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>
@endsection