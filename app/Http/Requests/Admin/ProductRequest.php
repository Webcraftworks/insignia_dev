<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($productId),
            ],

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'base_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],

            'seo_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'focus_keyword' => [
                'nullable',
                'string',
                'max:255',
            ],

            'canonical_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'og_image' => [
                'nullable',
                'string',
                'max:500',
            ],

            'noindex' => [
                'nullable',
                'boolean',
            ],
        ];
    }
}
