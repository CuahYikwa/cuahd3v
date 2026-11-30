@extends('layouts.admin')

@section('title', 'Kategori Layanan')
@section('page_title', 'Manajemen Kategori Layanan')

@section('content')
<div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }">
    {{-- Toolbar Atas --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-80">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari kode atau nama kategori..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
            >
            @if($search)
                <a href="{{ route('admin.categories.index') }}" class="btn-outline px-3 py-2 text-xs">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.categories.create') }}" class="btn-primary text-xs px-4 py-2.5 shrink-0">
            + Tambah Kategori
        </a>
    </div>

    {{-- Tabel Kategori --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Jumlah Layanan</th>
                        <th class="py-3.5 px-4">Urutan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-4 font-mono font-semibold text-brand-blue">
                                {{ $category->code ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-brand-navy">{{ $category->name }}</p>
                                @if($category->description)
                                    <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $category->description }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-600">
                                {{ $category->services_count }} layanan
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-600">
                                {{ $category->sort_order }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($category->is_active)
                                    <span class="px-2 py-0.5 text-[11px] font-mono rounded bg-emerald-50 text-emerald-700">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 text-[11px] font-mono rounded bg-slate-100 text-slate-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="px-2.5 py-1 text-xs font-medium text-brand-navy bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="deleteModal = true; deleteUrl = '{{ route('admin.categories.destroy', $category) }}'; deleteName = '{{ addslashes($category->name) }}'"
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
                                Tidak ada kategori layanan yang ditemukan.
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

    {{-- Modal Konfirmasi Hapus --}}
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
        <div @click.away="deleteModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-slate-200 shadow-lg">
            <h3 class="text-base font-bold text-brand-navy">Konfirmasi Hapus Kategori</h3>
            <p class="mt-2 text-sm text-slate-600">
                Apakah Anda yakin ingin menghapus kategori <strong x-text="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="deleteModal = false" class="btn-outline text-xs px-4 py-2">Batal</button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-lg transition-colors">
                        Ya, Hapus Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection