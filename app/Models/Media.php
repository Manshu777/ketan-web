<?php

namespace App\Models;

use App\Support\CloudMediaUrl;
use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'media';

    protected $fillable = [
        'type',
        'title',
        'slug',
        'description',
        'alt_text',
        'disk',
        'original_disk',
        'original_path',
        'mime',
        'extension',
        'size',
        'width',
        'height',
        'variants',
        'blur_data',
        'video_provider',
        'video_url',
        'video_embed_id',
        'thumbnail_path',
        'status',
        'is_featured',
        'is_active',
        'is_sample',
        'show_in_instagram',
        'is_behind_the_scenes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'variants' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'is_sample' => 'boolean',
            'show_in_instagram' => 'boolean',
            'is_behind_the_scenes' => 'boolean',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function scopeReady($query)
    {
        return $query->where('status', 'ready')->where('is_active', true);
    }

    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function url(?int $width = null): string
    {
        $variants = $this->variants ?? [];

        if ($variants === []) {
            if ($this->thumbnail_path) {
                return CloudMediaUrl::url($this->disk, $this->thumbnail_path);
            }

            return asset('brand/placeholder.svg');
        }

        $numeric = collect($variants)->mapWithKeys(fn ($path, $key) => [(int) $key => $path])->sortKeys();

        if ($width) {
            $path = $numeric->first(fn ($variant, $key) => $key >= $width) ?? $numeric->last();
        } else {
            $path = $numeric->last();
        }

        return CloudMediaUrl::url($this->disk, $path) ?? asset('brand/placeholder.svg');
    }

    public function srcset(): string
    {
        return collect($this->variants ?? [])
            ->sortKeys()
            ->map(fn ($path, $width) => CloudMediaUrl::url($this->disk, $path).' '.$width.'w')
            ->implode(', ');
    }

    public function poster(): string
    {
        if ($this->thumbnail_path) {
            return CloudMediaUrl::url($this->disk, $this->thumbnail_path);
        }

        return $this->url(800);
    }

    public function playbackSource(): ?string
    {
        if ($this->video_provider !== 'upload' || ! $this->original_path) {
            return null;
        }

        return CloudMediaUrl::url($this->disk, $this->original_path);
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 2;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function imageUrl(): ?string
{
    if (!$this->image) {
        return null;
    }

    return asset('storage/' . $this->image);
}
}
