<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChapterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canCreateComics() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'number' => ['required', 'integer', 'min:1', 'max:9999'],
            'is_published' => ['boolean'],
            'pages' => ['nullable', 'array', 'max:40'],
            'pages.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'number.required' => 'Nomor chapter wajib diisi.',
            'pages.*.image' => 'Setiap halaman harus berupa gambar.',
            'pages.*.max' => 'Ukuran tiap halaman maksimal 8 MB.',
        ];
    }
}
