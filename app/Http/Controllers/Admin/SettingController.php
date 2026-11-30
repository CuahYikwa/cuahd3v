<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:180'],
            'site_description' => ['required', 'string', 'max:300'],
            'hero_headline' => ['required', 'string', 'max:220'],
            'hero_subheadline' => ['required', 'string', 'max:500'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_whatsapp' => ['required', 'string', 'min:9', 'max:25'],
            'contact_address' => ['required', 'string', 'max:255'],
            'social_github' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'about_vision' => ['nullable', 'string', 'max:600'],
            'about_mission' => ['nullable', 'string', 'max:800'],
            'footer_text' => ['nullable', 'string', 'max:350'],
        ], [
            'site_name.required' => 'Nama website wajib diisi.',
            'contact_email.required' => 'Email kontak wajib diisi.',
            'contact_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'social_github.url' => 'URL GitHub harus diawali http:// atau https://.',
            'social_instagram.url' => 'URL Instagram harus diawali http:// atau https://.',
            'social_linkedin.url' => 'URL LinkedIn harus diawali http:// atau https://.',
        ]);

        // Normalisasi nomor WhatsApp agar diawali 62
        $cleanWa = preg_replace('/[^0-9]/', '', $validated['contact_whatsapp']);
        if (str_starts_with($cleanWa, '0')) {
            $cleanWa = '62' . substr($cleanWa, 1);
        }
        $validated['contact_whatsapp'] = $cleanWa;

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        if (method_exists(Setting::class, 'clearCache')) {
            Setting::clearCache();
        } else {
            cache()->forget('cuahd3v_site_settings');
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan website berhasil disimpan dan diterapkan.');
    }
}