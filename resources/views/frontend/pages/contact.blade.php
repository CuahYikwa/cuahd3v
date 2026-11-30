@extends('layouts.app')

@section('title', 'Hubungi Kami — CUAHD3V')
@section('meta_description', 'Hubungi CUAHD3V melalui formulir pesan atau WhatsApp untuk konsultasi layanan website, komputer, desain, dan pendampingan akademik.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-brand-blue">Kontak &amp; Konsultasi</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-brand-navy tracking-tight">Hubungi Kami</h1>
            <p class="mt-3 text-base text-slate-600 max-w-2xl">
                Sampaikan kebutuhan proyek, kendala komputer, atau keperluan pendampingan akademik Anda melalui formulir di bawah ini atau langsung melalui WhatsApp.
            </p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                {{-- Kolom Informasi Kontak --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 space-y-5">
                        <div>
                            <p class="font-mono text-xs uppercase text-slate-400">WhatsApp Resmi (Respon Cepat)</p>
                            <p class="mt-1 font-mono text-base font-bold text-brand-navy">+{{ $globalWaNumber }}</p>
                            <a href="https://wa.me/{{ $globalWaNumber }}?text={{ urlencode('Halo CUAHD3V, saya ingin berkonsultasi mengenai layanan Anda.') }}"
                               target="_blank"
                               rel="noopener"
                               class="mt-3 inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors">
                                Chat Langsung via WhatsApp
                            </a>
                        </div>

                        <div class="pt-4 border-t border-slate-200">
                            <p class="font-mono text-xs uppercase text-slate-400">Email</p>
                            <p class="mt-1 text-sm font-medium text-brand-navy">
                                {{ \App\Models\Setting::getValue('contact_email', 'hello@cuahd3v.test') }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-200">
                            <p class="font-mono text-xs uppercase text-slate-400">Lokasi Layanan</p>
                            <p class="mt-1 text-sm text-slate-700">
                                {{ \App\Models\Setting::getValue('contact_address', 'Kota Jayapura, Papua, Indonesia') }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-200">
                            <p class="font-mono text-xs uppercase text-slate-400 mb-2">Media Sosial</p>
                            <div class="flex flex-wrap gap-3 text-xs font-medium">
                                @if($gh = \App\Models\Setting::getValue('social_github'))
                                    <a href="{{ $gh }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:border-brand-blue text-brand-navy">GitHub</a>
                                @endif
                                @if($ig = \App\Models\Setting::getValue('social_instagram'))
                                    <a href="{{ $ig }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:border-brand-blue text-brand-navy">Instagram</a>
                                @endif
                                @if($li = \App\Models\Setting::getValue('social_linkedin'))
                                    <a href="{{ $li }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:border-brand-blue text-brand-navy">LinkedIn</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Form Kirim Pesan --}}
                <div class="lg:col-span-7">
                    <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-brand-navy mb-5">Formulir Pesan Pelanggan</h2>

                        @if (session('success'))
                            <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-sm text-rose-800">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                            @csrf

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Nama Anda / Instansi"
                                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="whatsapp" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor WhatsApp <span class="text-rose-500">*</span></label>
                                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="Contoh: 081234567890"
                                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm font-mono focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                                    @error('whatsapp') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="email@domain.com"
                                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="subject" class="block text-sm font-medium text-slate-700 mb-1.5">Subjek / Jenis Layanan <span class="text-rose-500">*</span></label>
                                    <input type="text" id="subject" name="subject" value="{{ old('subject', request('layanan')) }}" required placeholder="Contoh: Pembuatan Website Organisasi"
                                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                                    @error('subject') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-slate-700 mb-1.5">Detail Pesan / Kebutuhan <span class="text-rose-500">*</span></label>
                                <textarea id="message" name="message" rows="5" required placeholder="Jelaskan kebutuhan Anda secara singkat agar kami dapat memberikan solusi terbaik..."
                                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">{{ old('message') }}</textarea>
                                @error('message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <button type="submit" class="btn-primary px-6 py-3">
                                    Kirim Pesan Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection