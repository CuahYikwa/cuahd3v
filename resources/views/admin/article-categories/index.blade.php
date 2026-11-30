@extends('layouts.admin')

@section('title', 'Kategori Artikel')
@section('page_title', 'Manajemen Kategori Artikel')

@section('content')
<div x-data="{
    editModal: false,
    editUrl: '',
    editName: '',
    editDescription: '',
    deleteModal: false,
    deleteUrl: '',
    deleteName: ''
}">
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-slate-500">Kelola topik kategori untuk pengelompokan artikel dan tutorial.</p>
        <a href="{{ route('admin.articles.index') }}" class="btn-outline text-xs px-4 py-2">
            &larr; Kembali ke Daftar Artikel
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Tambah Kategori Artikel --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 self-start">
            <h3 class="text-sm font-bold text-brand-navy mb-4">Tambah Kategori Baru</h3>
            <form action="{{ route('admin.article-categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-medium text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Informasi Akademik"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium text-slate-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="3" placeholder="Penjelasan topik kategori..."
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full btn-primary text-xs py-2.5">
                    Simpan Kategori Artikel
                </button>
            </form>
        </div>

        {{-- Tabel Daftar Kategori Artikel --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4">Nama Kategori</th>
                            <th class="py-3.5 px-4">Slug</th>
                            <th class="py-3.5 px-4">Jumlah Artikel</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4">
                                    <p class="font-semibold text-brand-navy">{{ $category->name }}</p>
                                    @if($category->description)
                                        <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $category->description }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-slate-500">
                                    {{ $category->slug }}
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-slate-600">
                                    {{ $category->articles_count }} artikel
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="editModal = true; editUrl = '{{ route('admin.article-categories.update', $category) }}'; editName = '{{ addslashes($category->name) }}'; editDescription = '{{ addslashes($category->description ?? '') }}'"
                                            class="px-2.5 py-1 text-xs font-medium text-brand-navy bg-slate-100 hover:bg-slate-200 rounded-md transition-colors"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteModal = true; deleteUrl = '{{ route('admin.article-categories.destroy', $category) }}'; deleteName = '{{ addslashes($category->name) }}'"
                                            class="px-2.5 py-1 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-md transition-colors"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-sm text-slate-500">
                                    Belum ada kategori artikel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="px-4 py-3 border-t border-slate-200">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Edit Kategori Artikel --}}
    <div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
        <div @click.away="editModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-slate-200 shadow-lg">
            <h3 class="text-base font-bold text-brand-navy mb-4">Edit Kategori Artikel</h3>
            <form :action="editUrl" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" x-model="editName" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" x-model="editDescription" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none"></textarea>
                </div>
                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" @click="editModal = false" class="btn-outline text-xs px-4 py-2">Batal</button>
                    <button type="submit" class="btn-primary text-xs px-4 py-2">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
        <div @click.away="deleteModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-slate-200 shadow-lg">
            <h3 class="text-base font-bold text-brand-navy">Konfirmasi Hapus Kategori</h3>
            <p class="mt-2 text-sm text-slate-600">
                Apakah Anda yakin ingin menghapus kategori artikel <strong x-text="deleteName"></strong>?
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="deleteModal = false" class="btn-outline text-xs px-4 py-2">Batal</button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-lg transition-colors">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection