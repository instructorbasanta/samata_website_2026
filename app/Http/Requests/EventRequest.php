<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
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
        $event = $this->route('event'); // null on create, bound model on update

        return [
            'event_type_id' => [
                'required',
                // Non-trashed types only, or the type the event already has
                Rule::exists('event_types', 'id')->where(function ($query) use ($event) {
                    $query->where(function ($w) use ($event) {
                        $w->whereNull('deleted_at');
                        if ($event) {
                            $w->orWhere('id', $event->event_type_id);
                        }
                    });
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug'  => [
                'required', 'string', 'max:255',
                // Unique across ALL rows, including trashed ones
                Rule::unique('events', 'slug')->ignore($event),
            ],
            'event_start_date' => ['required', 'date_format:Y-m-d'],
            'event_end_date'   => ['required', 'date_format:Y-m-d', 'after_or_equal:event_start_date'],
            'event_start_time' => ['required', 'date_format:H:i'],
            'event_end_time'   => ['required', 'date_format:H:i'],
            'location'         => ['required', 'string', 'max:255'],
            'feature_image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image'     => ['nullable', 'boolean'],
            'display_rank'     => ['nullable', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string'],
        ];
    }

    /** On a single-day event the end time must come after the start time */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->hasAny([
                'event_start_date', 'event_end_date', 'event_start_time', 'event_end_time',
            ])) {
                return;
            }

            if ($this->event_start_date === $this->event_end_date
                && $this->event_end_time <= $this->event_start_time) {
                $validator->errors()->add(
                    'event_end_time',
                    'The end time must be after the start time when the event runs on a single day.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'event_type_id.required'            => 'Please select an event type.',
            'event_type_id.exists'              => 'The selected event type is not available.',
            'event_end_date.after_or_equal'     => 'The end date cannot be before the start date.',
            'slug.unique'                       => 'This slug is already in use (it may belong to an event in the trash).',
            'feature_image.max'                 => 'The image must not be larger than 2 MB.',
        ];
    }
}
