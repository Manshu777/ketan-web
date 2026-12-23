<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    public function __construct(
        private ImageProcessor $images,
        private ActivityLogger $activity,
    ) {}

    public function save(array $data, ?Category $category = null, ?UploadedFile $cover = null): Category
    {
        $category ??= new Category;
        $parentId = $data['parent_id'] ?? null;
        $parentId = $parentId === '' ? null : $parentId;

        if ($category->exists && $category->createsCycle($parentId ? (int) $parentId : null)) {
            throw ValidationException::withMessages([
                'parent_id' => 'A category cannot be placed inside itself or one of its subcategories.',
            ]);
        }

        if ($cover) {
            $processed = $this->images->store(
                $cover,
                'categories',
                config('studio.category_disk', 'public'),
                config('studio.category_originals_disk', 'local'),
            );
            $data['cover_path'] = $this->images->largestPath($processed);
        }

        $category->fill([
            'parent_id' => $parentId,
            'name' => $data['name'],
            'slug' => Category::uniqueSlug($data['slug'] ?: $data['name'], $category->id),
            'excerpt' => $data['excerpt'] ?? null,
            'description' => $data['description'] ?? null,
            'type' => $data['type'] ?? 'mixed',
            'cover_path' => $data['cover_path'] ?? $category->cover_path,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'show_in_nav' => (bool) ($data['show_in_nav'] ?? false),
            'show_on_homepage' => (bool) ($data['show_on_homepage'] ?? false),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'homepage_order' => (int) ($data['homepage_order'] ?? 0),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ]);

        $category->save();
        $this->activity->log($category->wasRecentlyCreated ? 'category.created' : 'category.updated', $category, [
            'name' => $category->name,
        ]);

        return $category;
    }

    public function delete(Category $category): void
    {
        if ($category->children()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Move or delete the subcategories before deleting this category.',
            ]);
        }

        if ($category->media()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'This category still contains photographs or videos. Move or remove them before deleting it.',
            ]);
        }

        DB::transaction(function () use ($category) {
            $category->slug = Category::uniqueSlug($category->slug.'-deleted-'.$category->id, $category->id);
            $category->save();
            $category->delete();
        });

        $this->activity->log('category.deleted', $category, ['name' => $category->name]);
    }

    public function reorder(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            foreach (array_values($ids) as $position => $id) {
                Category::query()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });

        $this->activity->log('category.reordered', null, ['ids' => $ids]);
    }
}
