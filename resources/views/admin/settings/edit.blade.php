@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Website & SEO')

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Bagian 1: Identitas & Meta SEO --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-brand-navy">Identitas Website &amp; SEO</h2>
                <p class="text-xs text-slate-500 mt-0.5">Informasi dasar yang tampil pada judul tab browser, header, dan deskripsi mesin pencari.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="site_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Brand / Website <span class="text-rose-500">*</span></label>
                    <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'CUAHD3V') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('site_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="site_tagline" class="block text-sm font-medium text-slate-700 mb-1.5">Tagline Utama <span class="text-rose-500">*</span></label>
                    <input type="text" id="site_tagline" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                    @error('site_tagline') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="site_description" class="block text-sm font-medium text-slate-700 mb-1.5">Meta Deskripsi Website (SEO) <span class="text-rose-500">*</span></label>
                <textarea id="site_description" name="site_description" rows="2" required
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                @error('site_description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Bagian 2: Teks Hero Section Beranda --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-brand-navy">Teks Hero Beranda</h2>
                <p class="text-xs text-slate-500 mt-0.5">Judul utama dan subjudul pengantar di halaman depan website.</p>
            </div>

            <div>
                <label for="hero_headline" class="block text-sm font-medium text-slate-700 mb-1.5">Headline Utama <span class="text-rose-500">*</span></label>
                <input type="text" id="hero_headline" name="hero_headline" value="{{ old('hero_headline', $settings['hero_headline'] ?? '') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                @error('hero_headline') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="hero_subheadline" class="block text-sm font-medium text-slate-700 mb-1.5">Subheadline / Penjelasan Singkat <span class="text-rose-500">*</span></label>
                <textarea id="hero_subheadline" name="hero_subheadline" rows="3" required
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">{{ old('hero_subheadline', $settings['hero_subheadline'] ?? '') }}</textarea>
                @error('hero_subheadline') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Bagian 3: Kontak & Media Sosial --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-brand-navy">Kontak Resmi &amp; Media Sosial</h2>
                <p class="text-xs text-slate-500 mt-0.5">Nomor WhatsApp ini otomatis digunakan pada seluruh tombol pemesanan jasa dan konsultasi publik.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="contact_whatsapp" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor WhatsApp <span class="text-rose-500">*</span></label>
                    <input type="text" id="contact_whatsapp" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings['contact_whatsapp'] ?? '') }}" required placeholder="6281234567890"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('contact_whatsapp') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="contact_email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Resmi <span class="text-rose-500">*</span></label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                    @error('contact_email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="contact_address" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat / Kota <span class="text-rose-500">*</span></label>
                    <input type="text" id="contact_address" name="contact_address" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                    @error('contact_address') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2">
                <div>
                    <label for="social_github" class="block text-sm font-medium text-slate-700 mb-1.5">URL GitHub</label>
                    <input type="url" id="social_github" name="social_github" value="{{ old('social_github', $settings['social_github'] ?? '') }}" placeholder="https://github.com/..."
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('social_github') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="social_instagram" class="block text-sm font-medium text-slate-700 mb-1.5">URL Instagram</label>
                    <input type="url" id="social_instagram" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}" placeholder="https://instagram.com/..."
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('social_instagram') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="social_linkedin" class="block text-sm font-medium text-slate-700 mb-1.5">URL LinkedIn</label>
                    <input type="url" id="social_linkedin" name="social_linkedin" value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}" placeholder="https://linkedin.com/in/..."
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-brand-blue focus:outline-none">
                    @error('social_linkedin') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Bagian 4: Visi, Misi & Teks Footer --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-brand-navy">Profil Tentang Kami &amp; Footer</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="about_vision" class="block text-sm font-medium text-slate-700 mb-1.5">Visi CUAHD3V</label>
                    <textarea id="about_vision" name="about_vision" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">{{ old('about_vision', $settings['about_vision'] ?? '') }}</textarea>
                </div>

                <div>
                    <label for="about_mission" class="block text-sm font-medium text-slate-700 mb-1.5">Misi CUAHD3V</label>
                    <textarea id="about_mission" name="about_mission" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">{{ old('about_mission', $settings['about_mission'] ?? '') }}</textarea>
                </div>
            </div>

            <div>
                <label for="footer_text" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Singkat Footer</label>
                <textarea id="footer_text" name="footer_text" rows="2"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end">
                <button type="submit" class="btn-primary text-xs px-6 py-2.5">
                    Simpan Semua Pengaturan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection