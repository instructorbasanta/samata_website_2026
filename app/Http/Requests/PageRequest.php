<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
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
        $page = $this->route('page'); // null on create, bound model on update

        return [
            'page_type_id' => [
                'required',
                // Active (non-trashed) types only, or the type the page already has
                Rule::exists('page_types', 'id')->where(function ($query) use ($page) {
                    $query->where(function ($w) use ($page) {
                        $w->whereNull('deleted_at');
                        if ($page) {
                            $w->orWhere('id', $page->page_type_id);
                        }
                    });
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug'  => [
                'required', 'string', 'max:255',
                // Unique across ALL rows, including trashed ones
                Rule::unique('pages', 'slug')->ignore($page),
            ],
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
            'page_type_id.required' => 'Please select a page type.',
            'page_type_id.exists'   => 'The selected page type is not available.',
            'slug.unique'           => 'This slug is already in use (it may belong to a page in the trash).',
            'feature_image.max'     => 'The image must not be larger than 2 MB.',
        ];
    }
}
