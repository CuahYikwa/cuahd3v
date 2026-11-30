<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $portfolioId = $this->route('portfolio')?->id;

        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => [
                'required',
                'string',
                'max:200',
                Rule::unique('portfolios', 'title')->ignore($portfolioId),
            ],
            'client_name' => ['nullable', 'string', 'max:150'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'technologies' => ['required', 'string', 'max:300'],
            'project_date' => ['nullable', 'date'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['published', 'draft'])],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama proyek wajib diisi.',
            'title.unique' => 'Nama proyek sudah terdaftar.',
            'short_description.required' => 'Ringkasan proyek wajib diisi.',
            'description.required' => 'Deskripsi lengkap proyek wajib diisi.',
            'technologies.required' => 'Teknologi yang digunakan wajib diisi.',
            'demo_url.url' => 'Format link demo harus berupa URL yang valid (diawali http:// atau https://).',
            'thumbnail.image' => 'Thumbnail harus berupa file gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
            'images.max' => 'Maksimal mengunggah 10 gambar tambahan sekaligus.',
            'images.*.image' => 'Setiap file galeri harus berupa gambar.',
            'images.*.mimes' => 'Format gambar galeri harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar galeri maksimal 2 MB.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ];
    }
}