<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VideoRequest extends FormRequest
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
            'url'  => trim((string) $this->input('url')),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug'  => [
                'required', 'string', 'max:255',
                // Unique across ALL rows, including trashed ones
                Rule::unique('videos', 'slug')->ignore($this->route('video')),
            ],
            // http(s) links only, which also blocks javascript: and similar schemes
            'url'               => ['required', 'string', 'max:2000', 'url', 'regex:/^https?:\/\//i'],
            'feature_image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image'      => ['nullable', 'boolean'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string', 'max:65000'],
            'status'            => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique'       => 'This slug is already in use (it may belong to a video in the trash).',
            'url.url'           => 'Please enter a valid link, for example https://www.youtube.com/watch?v=...',
            'url.regex'         => 'The link must start with http:// or https://',
            'feature_image.max' => 'The image must not be larger than 2 MB.',
        ];
    }
}
