<?php

namespace App\Models;

use App\Support\CloudMediaUrl;
use App\Support\Site;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'excerpt',
        'description',
        'type',
        'cover_path',
        'is_active',
        'show_in_nav',
        'show_on_homepage',
        'is_featured',
        'sort_order',
        'homepage_order',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_nav' => 'boolean',
            'show_on_homepage' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => app(Site::class)->flush());
        static::deleted(fn () => app(Site::class)->flush());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class)
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function coverUrl(): string
    {
        if ($this->cover_path) {
            if (str_starts_with($this->cover_path, 'http://') || str_starts_with($this->cover_path, 'https://')) {
                return $this->cover_path;
            }

            if (is_file(public_path($this->cover_path))) {
                return asset($this->cover_path);
            }

            return CloudMediaUrl::url(config('studio.category_disk', 'public'), $this->cover_path);
        }

        $media = $this->relationLoaded('media')
            ? $this->media->firstWhere('type', 'image')
            : $this->media()->where('type', 'image')->where('status', 'ready')->first();

        return $media?->url(800) ?? asset('brand/placeholder.svg');
    }

    public function publicName(): string
    {
        return $this->name;
    }

    public function ancestors(): Collection
    {
        $items = collect();
        $parent = $this->parent;

        while ($parent) {
            $items->prepend($parent);
            $parent = $parent->parent;
        }

        return $items;
    }

    public function selfAndDescendantIds(): array
    {
        $all = static::query()->get(['id', 'parent_id']);
        $ids = [$this->id];
        $growing = true;

        while ($growing) {
            $growing = false;

            foreach ($all as $category) {
                if ($category->parent_id && in_array($category->parent_id, $ids, true) && ! in_array($category->id, $ids, true)) {
                    $ids[] = $category->id;
                    $growing = true;
                }
            }
        }

        return $ids;
    }

    public function createsCycle(?int $parentId): bool
    {
        if ($parentId === null) {
            return false;
        }

        if ($parentId === $this->id) {
            return true;
        }

        $parent = static::query()->find($parentId);

        while ($parent) {
            if ($parent->id === $this->id) {
                return true;
            }

            $parent = $parent->parent;
        }

        return false;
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
}
