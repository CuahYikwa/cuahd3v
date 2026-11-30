<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $articleId = $this->route('article')?->id;

        return [
            'article_category_id' => ['required', 'exists:article_categories,id'],
            'title' => [
                'required',
                'string',
                'max:220',
                Rule::unique('articles', 'title')->ignore($articleId),
            ],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['published', 'draft'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'article_category_id.required' => 'Kategori artikel wajib dipilih.',
            'article_category_id.exists' => 'Kategori artikel tidak valid.',
            'title.required' => 'Judul artikel wajib diisi.',
            'title.unique' => 'Judul artikel sudah digunakan.',
            'content.required' => 'Isi konten artikel wajib diisi.',
            'thumbnail.image' => 'Thumbnail harus berupa file gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ];
    }
}