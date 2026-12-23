<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageContent();
    }

    protected function imageRules(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'mimetypes:image/jpeg,image/png,image/webp',
            'max:'.(int) config('studio.max_upload_kb', 20480),
        ];
    }

    protected function flags(array $fields): void
    {
        $values = [];

        foreach ($fields as $field) {
            $values[$field] = $this->boolean($field);
        }

        $this->merge($values);
    }
}
