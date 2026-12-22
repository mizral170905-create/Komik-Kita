<?php

namespace App\Http\Requests;

use App\Enums\ComicStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComicRequest extends FormRequest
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
            'synopsis' => ['required', 'string', 'max:5000'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'genres' => ['array', 'max:6'],
            'genres.*' => ['integer', 'exists:genres,id'],
            'status' => ['required', Rule::in(ComicStatus::values())],
            'is_published' => ['boolean'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'first_chapter_title' => ['nullable', 'string', 'max:150'],
            'first_chapter_is_published' => ['boolean'],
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
            'title.required' => 'Judul komik wajib diisi.',
            'synopsis.required' => 'Sinopsis wajib diisi.',
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.max' => 'Ukuran cover maksimal 4 MB.',
            'pages.*.image' => 'Setiap halaman harus berupa gambar.',
            'pages.*.max' => 'Ukuran tiap halaman maksimal 8 MB.',
        ];
    }
}
