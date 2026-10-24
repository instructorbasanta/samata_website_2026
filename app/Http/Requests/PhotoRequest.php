<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PhotoRequest extends FormRequest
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
        $photo = $this->route('photo'); // null on create, bound model on update

        return [
            'gallery_category_id' => [
                'required',
                // Active, non-trashed types only, or the type the photo already has
                Rule::exists('gallery_types', 'id')->where(function ($query) use ($photo) {
                    $query->where(function ($w) use ($photo) {
                        $w->where(function ($a) {
                            $a->whereNull('deleted_at')->where('status', true);
                        });
                        if ($photo) {
                            $w->orWhere('id', $photo->gallery_category_id);
                        }
                    });
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug'  => [
                'required', 'string', 'max:255',
                // Unique across ALL rows, including trashed ones
                Rule::unique('photos', 'slug')->ignore($photo),
            ],
            // The main image is required when creating and optional when editing
            'image' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', // 5 MB
            ],
            'thumb_image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // 2 MB
            'remove_thumb'      => ['nullable', 'boolean'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string'],
            'status'            => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'gallery_category_id.required' => 'Please select a gallery type.',
            'gallery_category_id.exists'   => 'The selected gallery type is not available.',
            'slug.unique'                  => 'This slug is already in use (it may belong to a photo in the trash).',
            'image.required'               => 'Please choose a photo to upload.',
            'image.max'                    => 'The photo must not be larger than 5 MB.',
            'thumb_image.max'              => 'The thumbnail must not be larger than 2 MB.',
        ];
    }
}
