@extends('layouts.admin')

@section('title', 'Layanan Jasa')
@section('page_title', 'Manajemen Layanan Jasa')

@section('content')
<div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }">
    {{-- Filter & Toolbar --}}
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form action="{{ route('admin.services.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama layanan..."
                class="w-full sm:w-60 rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
            >

            <select name="category_id" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-brand-blue focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                        {{ $cat->code ? $cat->code . ' — ' : '' }}{{ $cat->name }}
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
                <a href="{{ route('admin.services.index') }}" class="text-xs text-slate-500 hover:text-brand-navy px-2">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.services.create') }}" class="btn-primary text-xs px-4 py-2.5 shrink-0 self-start lg:self-auto">
            + Tambah Layanan
        </a>
    </div>

    {{-- Tabel Layanan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">Layanan</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Estimasi Harga</th>
                        <th class="py-3.5 px-4">Urutan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($services as $service)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if($service->image)
                                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center font-mono text-[10px] text-slate-400 shrink-0">
                                            SRV
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="font-semibold text-brand-navy truncate max-w-xs">{{ $service->title }}</p>
                                            @if($service->is_featured)
                                                <span class="px-1.5 py-0.5 text-[10px] font-mono rounded bg-blue-50 text-brand-blue shrink-0">Unggulan</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 truncate max-w-sm mt-0.5">{{ $service->short_description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <span class="font-mono text-brand-blue">{{ $service->category->code ?? '' }}</span>
                                {{ $service->category->name ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-700">
                                {{ $service->price_label ?? 'Konsultasi Harga' }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-600">
                                {{ $service->sort_order }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 text-[11px] font-mono rounded {{ $service->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                       class="px-2.5 py-1 text-xs font-medium text-brand-navy bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="deleteModal = true; deleteUrl = '{{ route('admin.services.destroy', $service) }}'; deleteName = '{{ addslashes($service->title) }}'"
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
                                Belum ada data layanan jasa yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($services->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $services->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
        <div @click.away="deleteModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-slate-200 shadow-lg">
            <h3 class="text-base font-bold text-brand-navy">Konfirmasi Hapus Layanan</h3>
            <p class="mt-2 text-sm text-slate-600">
                Apakah Anda yakin ingin menghapus layanan <strong x-text="deleteName"></strong>? Data dan gambar layanan akan dihapus permanen.
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="deleteModal = false" class="btn-outline text-xs px-4 py-2">Batal</button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-lg transition-colors">
                        Ya, Hapus Layanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection