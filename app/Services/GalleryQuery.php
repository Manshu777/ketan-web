<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GalleryQuery
{
    public function paginate(?Category $category = null, ?string $collection = null, bool $featuredOnly = false, ?string $path = null): LengthAwarePaginator
    {
        $paginator = Media::query()
            ->ready()
            ->when($featuredOnly, fn ($query) => $query->featured())
            ->when($category, function ($query) use ($category) {
                $ids = $category->selfAndDescendantIds();
                $query->whereHas('categories', fn ($categories) => $categories->whereIn('categories.id', $ids));
            })
            ->when($collection, function ($query) use ($collection) {
                $category = Category::query()->where('slug', $collection)->first();
                $ids = $category ? $category->selfAndDescendantIds() : [];

                $query->whereHas('categories', fn ($categories) => $categories->whereIn('categories.id', $ids !== [] ? $ids : [0]));
            })
            ->with('categories:id,name,slug')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate((int) config('studio.gallery_per_page', 12));

        if ($path) {
            $paginator->setPath($path);
        }

        return $paginator->withQueryString();
    }
}
