<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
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
        $course = $this->route('course'); // null on create, bound model on update

        return [
            'course_level_id' => [
                'required',
                // Non-trashed levels only, or the level the course already has
                Rule::exists('course_levels', 'id')->where(function ($query) use ($course) {
                    $query->where(function ($w) use ($course) {
                        $w->whereNull('deleted_at');
                        if ($course) {
                            $w->orWhere('id', $course->course_level_id);
                        }
                    });
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug'  => [
                'required', 'string', 'max:255',
                // Unique across ALL rows, including trashed ones
                Rule::unique('courses', 'slug')->ignore($course),
            ],
            'feature_image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image'      => ['nullable', 'boolean'],
            'display_rank'      => ['nullable', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string'],
            'status'            => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_level_id.required' => 'Please select a course level.',
            'course_level_id.exists'   => 'The selected course level is not available.',
            'slug.unique'              => 'This slug is already in use (it may belong to a course in the trash).',
            'feature_image.max'        => 'The image must not be larger than 2 MB.',
        ];
    }
}
