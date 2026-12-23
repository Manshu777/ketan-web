<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'key',
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'og_image',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    public function content(string $key, mixed $default = null): mixed
    {
        return data_get($this->content, $key, $default);
    }
}
