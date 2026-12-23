<?php

namespace App\Models;

use App\Support\Site;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HeroSlide extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'eyebrow',
        'heading',
        'description',
        'image_path',
        'mobile_image_path',
        'alt_text',
        'primary_label',
        'primary_url',
        'secondary_label',
        'secondary_url',
        'is_active',
        'is_sample',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        return $this->image_path
            ? app(Site::class)->asset($this->image_path)
            : asset('brand/placeholder.svg');
    }

    public function mobileImageUrl(): ?string
    {
        return $this->mobile_image_path
            ? app(Site::class)->asset($this->mobile_image_path)
            : null;
    }
}
