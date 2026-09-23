<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RedirectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        $redirect = $this->route('redirect');

        return [
            'old_url' => [
                'required',
                'string',
                'max:255',
                Rule::unique('redirects', 'old_url')->ignore($redirect?->id),
            ],
            'new_url' => [
                'required',
                'string',
                'max:255',
            ],
            'redirect_type' => [
                'required',
                'integer',
                'in:301,302,307,308',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'old_url' => 'old URL',
            'new_url' => 'new URL',
            'redirect_type' => 'redirect type',
        ];
    }
}
