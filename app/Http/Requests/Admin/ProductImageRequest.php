<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'exists:products,id',
            ],

            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'alt_text' => [
                'nullable',
                'string',
                'max:255',
            ],

            'is_mockup_base' => [
                'nullable',
                'boolean',
            ],

            'print_area_coordinates' => [
                'nullable',
                'array',
            ],

            'print_area_coordinates.x' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'print_area_coordinates.y' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'print_area_coordinates.width' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'print_area_coordinates.height' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'product_id' => 'product',
            'alt_text' => 'alt text',
            'is_mockup_base' => 'mockup base',
            'print_area_coordinates' => 'print area coordinates',
        ];
    }
}
