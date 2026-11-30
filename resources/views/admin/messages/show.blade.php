@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('page_title', 'Detail Pesan Pelanggan')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.messages.index') }}" class="btn-outline text-xs px-4 py-2">
            &larr; Kembali ke Pesan Masuk
        </a>

        <form action="{{ route('admin.messages.status', $message) }}" method="POST" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <select name="status" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium bg-white focus:border-brand-blue focus:outline-none">
                <option value="unread" {{ $message->status === 'unread' ? 'selected' : '' }}>Tandai Belum Dibaca</option>
                <option value="read" {{ $message->status === 'read' ? 'selected' : '' }}>Tandai Sudah Dibaca</option>
                <option value="replied" {{ $message->status === 'replied' ? 'selected' : '' }}>Tandai Sudah Dibalas</option>
            </select>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        {{-- Header Informasi Pengirim --}}
        <div class="p-6 border-b border-slate-200 bg-slate-50/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <h2 class="text-lg font-bold text-brand-navy">{{ $message->subject }}</h2>
                <span class="text-xs font-mono text-slate-500">
                    {{ $message->created_at->format('d M Y, H:i') }} WIT
                </span>
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <p class="text-slate-400 font-mono uppercase">Pengirim</p>
                    <p class="font-semibold text-brand-navy text-sm mt-0.5">{{ $message->name }}</p>
                </div>
                <div>
                    <p class="text-slate-400 font-mono uppercase">Email</p>
                    <p class="font-medium text-slate-700 text-sm mt-0.5">{{ $message->email }}</p>
                </div>
                <div>
                    <p class="text-slate-400 font-mono uppercase">Nomor WhatsApp</p>
                    <p class="font-mono font-semibold text-brand-blue text-sm mt-0.5">{{ $message->whatsapp }}</p>
                </div>
            </div>
        </div>

        {{-- Isi Pesan --}}
        <div class="p-6 sm:p-8">
            <p class="text-xs font-mono uppercase text-slate-400 mb-3">Isi Pesan:</p>
            <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 p-5 rounded-lg border border-slate-100">{{ $message->message }}</div>
        </div>

        {{-- Tombol Tindak Lanjut --}}
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $message->whatsapp_url }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors">
                    <span>Balas via WhatsApp</span>
                </a>

                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
                   class="btn-outline text-xs px-4 py-2.5">
                    Balas via Email
                </a>
            </div>

            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini secara permanen?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                    Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection