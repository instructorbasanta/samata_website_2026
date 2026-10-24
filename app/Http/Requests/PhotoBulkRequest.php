<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PhotoBulkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protected by the 'admin' middleware
    }

    public function rules(): array
    {
        return [
            'gallery_category_id' => [
                'required',
                // Active, non-trashed types only
                Rule::exists('gallery_types', 'id')->where(function ($query) {
                    $query->whereNull('deleted_at')->where('status', true);
                }),
            ],
            'images'   => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // 5 MB each
            'titles'   => ['nullable', 'array', 'max:20'],
            'titles.*' => ['nullable', 'string', 'max:255'],
            'status'   => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'gallery_category_id.required' => 'Please select a gallery type.',
            'gallery_category_id.exists'   => 'The selected gallery type is not available.',
            'images.required'              => 'Please choose at least one photo.',
            'images.max'                   => 'You can upload at most 20 photos at a time.',
            'images.*.uploaded'            => 'A photo failed to upload. It may be larger than the server allows.',
            'images.*.image'               => 'Each file must be an image.',
            'images.*.mimes'               => 'Each photo must be a JPG, PNG or WebP file.',
            'images.*.max'                 => 'Each photo must not be larger than 5 MB.',
            'titles.*.max'                 => 'A title must not be longer than 255 characters.',
        ];
    }
}
