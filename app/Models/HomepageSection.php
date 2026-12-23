<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = [
        'key',
        'eyebrow',
        'heading',
        'content',
        'is_enabled',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_enabled' => 'boolean',
        ];
    }

    public function content(string $key, mixed $default = null): mixed
    {
        return data_get($this->content, $key, $default);
    }
}
