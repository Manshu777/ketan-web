<?php

namespace App\Http\Requests\Admin;

class CategoryRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->flags(['is_active', 'show_in_nav', 'show_on_homepage', 'is_featured']);
        $this->merge([
            'parent_id' => $this->input('parent_id') ?: null,
            'slug' => $this->input('slug') ?: $this->input('name'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:180'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:8000'],
            'type' => ['required', 'in:photos,videos,mixed'],
            'cover' => $this->imageRules(),
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'homepage_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'is_active' => ['boolean'],
            'show_in_nav' => ['boolean'],
            'show_on_homepage' => ['boolean'],
            'is_featured' => ['boolean'],
        ];
    }
}
