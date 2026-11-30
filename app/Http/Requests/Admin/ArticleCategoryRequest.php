<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('article_category')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('article_categories', 'name')->ignore($categoryId),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori artikel wajib diisi.',
            'name.unique' => 'Nama kategori artikel sudah terdaftar.',
            'name.max' => 'Nama kategori maksimal 120 karakter.',
        ];
    }
}