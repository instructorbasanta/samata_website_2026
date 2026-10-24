<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protected by the 'admin' middleware
    }

    public function rules(): array
    {
        $team = $this->route('team'); // null on create, bound model on update

        return [
            'team_type_id' => [
                'required',
                // Active, non-trashed types only, or the type the member already has
                Rule::exists('team_types', 'id')->where(function ($query) use ($team) {
                    $query->where(function ($w) use ($team) {
                        $w->where(function ($a) {
                            $a->whereNull('deleted_at')->where('status', true);
                        });
                        if ($team) {
                            $w->orWhere('id', $team->team_type_id);
                        }
                    });
                }),
            ],
            'name'                   => ['required', 'string', 'max:255'],
            'designation'            => ['required', 'string', 'max:255'],
            'academic_qualification' => ['nullable', 'string', 'max:255'],
            'display_rank'           => ['nullable', 'integer', 'min:0'],
            'feature_image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image'           => ['nullable', 'boolean'],
            'short_description'      => ['nullable', 'string', 'max:500'],
            'description'            => ['nullable', 'string'],
            'status'                 => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'team_type_id.required' => 'Please select a team type.',
            'team_type_id.exists'   => 'The selected team type is not available.',
            'feature_image.max'     => 'The image must not be larger than 2 MB.',
        ];
    }
}
