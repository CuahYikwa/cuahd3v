@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('page_title', 'Manajemen Pesan Pelanggan')

@section('content')
<div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }">
    {{-- Tab Status & Pencarian --}}
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.messages.index') }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ !$status ? 'bg-brand-navy text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $status === 'unread' ? 'bg-brand-blue text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                Belum Dibaca ({{ $counts['unread'] }})
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'read']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $status === 'read' ? 'bg-brand-navy text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                Sudah Dibaca ({{ $counts['read'] }})
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'replied']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $status === 'replied' ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                Sudah Dibalas ({{ $counts['replied'] }})
            </a>
        </div>

        <form action="{{ route('admin.messages.index') }}" method="GET" class="flex items-center gap-2">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari pengirim, WA, subjek..."
                class="w-full sm:w-64 rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
            >
            <button type="submit" class="btn-outline px-3.5 py-2 text-xs">Cari</button>
            @if($search)
                <a href="{{ route('admin.messages.index', $status ? ['status' => $status] : []) }}" class="text-xs text-slate-500 hover:text-brand-navy px-1">Reset</a>
            @endif
        </form>
    </div>

    {{-- Tabel Pesan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">Pengirim</th>
                        <th class="py-3.5 px-4">Subjek &amp; Cuplikan Pesan</th>
                        <th class="py-3.5 px-4">WhatsApp</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($messages as $msg)
                        <tr class="{{ $msg->status === 'unread' ? 'bg-blue-50/25 font-medium' : 'hover:bg-slate-50/60' }}">
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-brand-navy">{{ $msg->name }}</p>
                                <p class="text-xs text-slate-500">{{ $msg->email }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('admin.messages.show', $msg) }}" class="font-semibold text-brand-navy hover:text-brand-blue transition-colors">
                                    {{ $msg->subject }}
                                </a>
                                <p class="text-xs text-slate-500 line-clamp-1 max-w-md mt-0.5">{{ $msg->message }}</p>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-700 whitespace-nowrap">
                                {{ $msg->whatsapp }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $msg->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($msg->status === 'unread')
                                    <span class="px-2 py-0.5 text-[11px] font-mono rounded bg-blue-100 text-brand-blue">Belum Dibaca</span>
                                @elseif ($msg->status === 'replied')
                                    <span class="px-2 py-0.5 text-[11px] font-mono rounded bg-emerald-50 text-emerald-700">Sudah Dibalas</span>
                                @else
                                    <span class="px-2 py-0.5 text-[11px] font-mono rounded bg-slate-100 text-slate-600">Dibaca</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.messages.show', $msg) }}"
                                       class="px-2.5 py-1 text-xs font-medium text-brand-navy bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                                        Baca
                                    </a>
                                    <a href="{{ $msg->whatsapp_url }}" target="_blank" rel="noopener"
                                       class="px-2.5 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-md transition-colors">
                                        WhatsApp
                                    </a>
                                    <button
                                        type="button"
                                        @click="deleteModal = true; deleteUrl = '{{ route('admin.messages.destroy', $msg) }}'; deleteName = '{{ addslashes($msg->name) }}'"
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
                                Belum ada pesan pelanggan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($messages->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" x-cloak>
        <div @click.away="deleteModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-slate-200 shadow-lg">
            <h3 class="text-base font-bold text-brand-navy">Konfirmasi Hapus Pesan</h3>
            <p class="mt-2 text-sm text-slate-600">
                Apakah Anda yakin ingin menghapus pesan dari <strong x-text="deleteName"></strong>?
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="deleteModal = false" class="btn-outline text-xs px-4 py-2">Batal</button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-lg transition-colors">
                        Ya, Hapus Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection