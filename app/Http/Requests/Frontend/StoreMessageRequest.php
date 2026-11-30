<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc,dns', 'max:150'],
            'whatsapp' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi agar kami dapat menghubungi Anda.',
            'whatsapp.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, atau tanda +.',
            'whatsapp.min' => 'Nomor WhatsApp minimal 9 digit.',
            'subject.required' => 'Subjek atau keperluan pesan wajib diisi.',
            'message.required' => 'Isi pesan wajib ditulis.',
            'message.min' => 'Pesan terlalu singkat (minimal 10 karakter).',
        ];
    }
}