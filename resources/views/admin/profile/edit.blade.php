@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page_title', 'Profil & Keamanan Akun Admin')

@section('content')
<div class="max-w-3xl space-y-6">
    {{-- Form Informasi Profil --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
        <div class="border-b border-slate-100 pb-3 mb-5">
            <h2 class="text-base font-bold text-brand-navy">Informasi Profil Pengelola</h2>
            <p class="text-xs text-slate-500 mt-0.5">Nama dan bio ini juga ditampilkan pada kartu pengelola di halaman Tentang Kami.</p>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Login Admin <span class="text-rose-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="bio" class="block text-sm font-medium text-slate-700 mb-1.5">Bio / Keahlian Singkat</label>
                <textarea id="bio" name="bio" rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
                @error('bio') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 border-t border-slate-200 flex justify-end">
                <button type="submit" class="btn-primary text-xs px-5 py-2.5">Simpan Perubahan Profil</button>
            </div>
        </form>
    </div>

    {{-- Form Ubah Password --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
        <div class="border-b border-slate-100 pb-3 mb-5">
            <h2 class="text-base font-bold text-brand-navy">Perbarui Password Login</h2>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan kombinasi huruf dan angka minimal 8 karakter untuk menjaga keamanan akses admin.</p>
        </div>

        <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1.5">Password Saat Ini <span class="text-rose-500">*</span></label>
                <input type="password" id="current_password" name="current_password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                @error('current_password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                    <input type="password" id="password" name="password" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password Baru <span class="text-rose-500">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-blue focus:outline-none">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-200 flex justify-end">
                <button type="submit" class="btn-primary text-xs px-5 py-2.5">Ganti Password</button>
            </div>
        </form>
    </div>
</div>
@endsection