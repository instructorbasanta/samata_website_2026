<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protected by the 'admin' middleware
    }

    // Only these two fields can be edited from the admin panel
    public function rules(): array
    {
        return [
            'status'   => ['nullable', 'boolean'],
            'response' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'response.max' => 'The response must not be longer than 5000 characters.',
        ];
    }
}
