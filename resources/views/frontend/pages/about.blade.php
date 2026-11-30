@extends('layouts.app')

@section('title', 'Tentang Kami — CUAHD3V')
@section('meta_description', 'Mengenal profil CUAHD3V, visi misi, keahlian teknologi, dan layanan solusi digital, komputer, serta pendampingan akademik.')

@section('content')
    <section class="border-b border-slate-200 bg-slate-50 py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-brand-blue">Tentang CUAHD3V</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-brand-navy tracking-tight max-w-3xl">
                Menggabungkan Rekayasa Perangkat Lunak, Pemeliharaan Sistem, dan Ketelitian Akademik.
            </h1>
        </div>
    </section>

    <section class="py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            {{-- Profil & Pengelola --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7 space-y-4 text-slate-600 leading-relaxed">
                    <h2 class="text-xl font-bold text-brand-navy">Profil Platform</h2>
                    <p>
                        <strong>CUAHD3V — Digital Services &amp; Creative Solutions</strong> hadir sebagai platform layanan terpadu yang berfokus pada pengembangan website, sistem informasi berbasis web, layanan teknis komputer dan laptop, desain komunikasi visual, serta pendampingan teknis penyusunan karya akademik.
                    </p>
                    <p>
                        Berangkat dari kebutuhan nyata pelajar, mahasiswa, organisasi kemasyarakatan, lembaga pendidikan, hingga pelaku usaha lokal, kami mengutamakan penyelesaian masalah yang praktis, ringan digunakan, rapi secara struktur, dan dapat diandalkan dalam jangka panjang.
                    </p>
                </div>

                <div class="lg:col-span-5 bg-slate-50 border border-slate-200 rounded-xl p-6">
                    <p class="font-mono text-xs uppercase tracking-wider text-brand-blue">Pengelola Utama</p>
                    <h3 class="mt-1 text-lg font-bold text-brand-navy">{{ $owner->name ?? 'CUAHD3V Lead Developer' }}</h3>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        {{ $owner->bio ?? 'Full-Stack Web Developer, IT Support Specialist, dan Konsultan Teknis Digital & Akademik.' }}
                    </p>
                    <div class="mt-5 pt-4 border-t border-slate-200 text-xs font-mono text-slate-500">
                        Basis Operasional: {{ \App\Models\Setting::getValue('contact_address', 'Kota Jayapura, Papua, Indonesia') }}
                    </div>
                </div>
            </div>

            {{-- Visi & Misi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-200">
                <div class="bg-white border border-slate-200 rounded-xl p-7">
                    <span class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">Visi</span>
                    <p class="mt-3 text-base font-medium text-brand-navy leading-relaxed">
                        {{ \App\Models\Setting::getValue('about_vision') }}
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-7">
                    <span class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-blue">Misi</span>
                    <p class="mt-3 text-base font-medium text-brand-navy leading-relaxed">
                        {{ \App\Models\Setting::getValue('about_mission') }}
                    </p>
                </div>
            </div>

            {{-- Teknologi & Kompetensi --}}
            <div class="pt-8 border-t border-slate-200">
                <h2 class="text-xl font-bold text-brand-navy mb-6">Teknologi &amp; Kompetensi Inti</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
                    <div class="border border-slate-200 rounded-xl p-5">
                        <h3 class="font-bold text-brand-navy">Web &amp; Backend</h3>
                        <p class="mt-2 font-mono text-xs text-slate-600 leading-relaxed">
                            PHP 8, Laravel Framework, Eloquent ORM, REST API, MySQL, SQLite, Authentication &amp; Security.
                        </p>
                    </div>
                    <div class="border border-slate-200 rounded-xl p-5">
                        <h3 class="font-bold text-brand-navy">Frontend &amp; UI</h3>
                        <p class="mt-2 font-mono text-xs text-slate-600 leading-relaxed">
                            HTML5, CSS3, Tailwind CSS, Bootstrap 5, JavaScript ES6+, Alpine.js, Responsive Design.
                        </p>
                    </div>
                    <div class="border border-slate-200 rounded-xl p-5">
                        <h3 class="font-bold text-brand-navy">IT &amp; System Support</h3>
                        <p class="mt-2 font-mono text-xs text-slate-600 leading-relaxed">
                            Windows 10/11 Deployment, Driver &amp; BIOS Diagnostics, Data Recovery, System Optimization.
                        </p>
                    </div>
                    <div class="border border-slate-200 rounded-xl p-5">
                        <h3 class="font-bold text-brand-navy">Academic &amp; Design</h3>
                        <p class="mt-2 font-mono text-xs text-slate-600 leading-relaxed">
                            Struktur Karya Ilmiah, Visualisasi Data Penelitian, Formatting Naskah, Desain Grafis Digital.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection