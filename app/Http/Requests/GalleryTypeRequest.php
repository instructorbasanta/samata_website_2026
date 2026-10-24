<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GalleryTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protected by the 'admin' middleware
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        $this->merge([
            'slug' => Str::slug($slug ?: (string) $this->input('title')),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug'  => [
                'required', 'string', 'max:255',
                // Unique across ALL rows, including trashed ones
                Rule::unique('gallery_types', 'slug')->ignore($this->route('gallery_type')),
            ],
            'feature_image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image'      => ['nullable', 'boolean'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string'],
            'status'            => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique'       => 'This slug is already in use (it may belong to a gallery type in the trash).',
            'feature_image.max' => 'The image must not be larger than 2 MB.',
        ];
    }
}
