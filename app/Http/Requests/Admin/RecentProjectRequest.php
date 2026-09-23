<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecentProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        $project = $this->route('recent_project');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('recent_projects', 'slug')->ignore($project?->id),
            ],
            'client_name' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'project_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:draft,published,Draft,Published'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'media' => ['nullable', 'array'],
            'media.*' => ['file', 'mimes:jpg,jpeg,png,webp,mp4,mov,avi,webm', 'max:20000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'media' => 'project media',
            'featured_image' => 'featured image',
            'client_name' => 'client name',
            'project_year' => 'project year',
        ];
    }
}
