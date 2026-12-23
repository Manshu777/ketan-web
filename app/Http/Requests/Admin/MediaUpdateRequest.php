<?php

namespace App\Http\Requests\Admin;

class MediaUpdateRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->flags(['is_featured', 'is_active', 'show_in_instagram', 'is_behind_the_scenes']);
        $this->merge(['slug' => $this->input('slug') ?: $this->input('title')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'replacement' => $this->imageRules(),
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'show_in_instagram' => ['boolean'],
            'is_behind_the_scenes' => ['boolean'],
        ];
    }
}
