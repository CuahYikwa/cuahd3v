@extends('layouts.admin')

@section('title', 'Manajemen Portofolio')
@section('page_title', 'Manajemen Portofolio Proyek')

@section('content')
<div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }">
    {{-- Toolbar & Filter --}}
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form action="{{ route('admin.portfolios.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari proyek, klien, teknologi..."
                class="w-full sm:w-64 rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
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
                <a href="{{ route('admin.portfolios.index') }}" class="text-xs text-slate-500 hover:text-brand-navy px-2">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.portfolios.create') }}" class="btn-primary text-xs px-4 py-2.5 shrink-0 self-start lg:self-auto">
            + Tambah Portofolio
        </a>
    </div>

    {{-- Tabel Portofolio --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">Proyek</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Teknologi</th>
                        <th class="py-3.5 px-4">Tanggal &amp; Galeri</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($portfolios as $portfolio)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if($portfolio->thumbnail)
                                        <img src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="{{ $portfolio->title }}" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center font-mono text-[10px] text-slate-400 shrink-0">
                                            PRJ
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="font-semibold text-brand-navy truncate max-w-xs">{{ $portfolio->title }}</p>
                                            @if($portfolio->is_featured)
                                                <span class="px-1.5 py-0.5 text-[10px] font-mono rounded bg-blue-50 text-brand-blue shrink-0">Unggulan</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            {{ $portfolio->client_name ? 'Klien: ' . $portfolio->client_name : 'Proyek Mandiri / Internal' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                {{ $portfolio->category->name ?? 'Umum' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1 max-w-xs">
                                    @foreach ($portfolio->technology_list as $tech)
                                        <span class="px-2 py-0.5 text-[11px] font-mono bg-slate-100 text-slate-700 rounded">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <p class="font-mono">{{ $portfolio->project_date ? $portfolio->project_date->format('d M Y') : '—' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">+{{ $portfolio->images_count }} foto galeri</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 text-[11px] font-mono rounded {{ $portfolio->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $portfolio->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if($portfolio->demo_url)
                                        <a href="{{ $portfolio->demo_url }}" target="_blank" rel="noopener"
                                           class="px-2.5 py-1 text-xs font-medium text-brand-blue bg-blue-50 hover:bg-blue-100 rounded-md transition-colors">
                                            Demo
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}"
                                       class="px-2.5 py-1 text-xs font-medium text-brand-navy bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="deleteModal = true; deleteUrl = '{{ route('admin.portfolios.destroy', $portfolio) }}'; deleteName = '{{ addslashes($portfolio->title) }}'"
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
                                Belum ada proyek portofolio yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($portfolios->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $portfolios->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
        <div @click.away="deleteModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-slate-200 shadow-lg">
            <h3 class="text-base font-bold text-brand-navy">Konfirmasi Hapus Portofolio</h3>
            <p class="mt-2 text-sm text-slate-600">
                Apakah Anda yakin ingin menghapus proyek <strong x-text="deleteName"></strong>? Seluruh thumbnail dan galeri gambar terkait juga akan dihapus permanen.
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="deleteModal = false" class="btn-outline text-xs px-4 py-2">Batal</button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-lg transition-colors">
                        Ya, Hapus Portofolio
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection