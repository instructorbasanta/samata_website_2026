<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is already protected by the 'admin' middleware
    }

    public function rules(): array
    {
        $rules = [
            'title'  => ['required', 'string', 'max:255'],
            'value'  => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ];

        // The key is only set when creating; it is read-only afterwards
        if ($this->isMethod('post')) {
            $rules['key'] = [
                'required', 'string', 'max:255',
                'regex:/^[a-z0-9_]+$/',
                'unique:settings,key',
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'key.regex'  => 'The key may only contain lowercase letters, numbers and underscores (e.g. school_phone).',
            'key.unique' => 'This key is already in use (it may belong to a deleted setting).',
        ];
    }
}
