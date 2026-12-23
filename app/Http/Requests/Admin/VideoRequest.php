<?php

namespace App\Http\Requests\Admin;

class VideoRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->flags(['is_featured', 'is_active', 'is_sample']);
        $this->merge(['slug' => $this->input('slug') ?: $this->input('title')]);
    }

    public function rules(): array
    {
        $creating = $this->isMethod('post');

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'video_provider' => ['required', 'in:upload,youtube,vimeo'],
            'video_url' => ['nullable', 'string', 'max:500', 'required_unless:video_provider,upload'],
            'video' => array_merge(
                [$creating && $this->input('video_provider') === 'upload' ? 'required' : 'nullable', 'file', 'mimetypes:video/mp4'],
                ['max:'.(int) config('studio.max_upload_kb', 20480)],
            ),
            'thumbnail' => $this->imageRules(),
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'is_sample' => ['boolean'],
        ];
    }
}
