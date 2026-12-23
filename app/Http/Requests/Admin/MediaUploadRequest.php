<?php

namespace App\Http\Requests\Admin;

class MediaUploadRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->flags(['is_featured', 'is_active', 'show_in_instagram', 'is_behind_the_scenes']);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'files' => ['required', 'array', 'min:1', 'max:40'],
            'files.*' => $this->imageRules(true),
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
