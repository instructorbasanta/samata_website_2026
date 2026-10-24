<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protected by the 'admin' middleware
    }

    // Build the slug from the title when it is left empty, and always normalise it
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
            'title'  => ['required', 'string', 'max:255'],
            'slug'   => [
                'required', 'string', 'max:255',
                // Unique across ALL rows, including trashed ones
                Rule::unique('page_types', 'slug')->ignore($this->route('page_type')),
            ],
            'status' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'This slug is already in use (it may belong to a page type in the trash).',
        ];
    }
}
