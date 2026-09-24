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

    protected function prepareForValidation(): void
    {
        $data = $this->all();

        if (array_key_exists('base_price', $data) && ($data['base_price'] === '' || $data['base_price'] === null)) {
            $data['base_price'] = 0;
        }

        if (array_key_exists('coupon_amount', $data) && ($data['coupon_amount'] === '' || $data['coupon_amount'] === null)) {
            $data['coupon_amount'] = null;
        }

        if (array_key_exists('advance_amount', $data) && ($data['advance_amount'] === '' || $data['advance_amount'] === null)) {
            $data['advance_amount'] = null;
        }

        $this->replace($data);
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        $rules = [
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
                'nullable',
                'numeric',
                'min:0',
            ],

            'coupon_available' => [
                'nullable',
                'boolean',
            ],

            'coupon_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'advance_amount' => [
                'nullable',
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

        if ($this->boolean('coupon_available')) {
            $rules['advance_amount'] = [
                'required',
                'numeric',
                'min:0',
            ];
        }

        return $rules;
    }
}
