<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\GalleryQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->with('parent')
            ->with(['children' => fn ($query) => $query->active()->orderBy('sort_order')])
            ->withCount(['media' => fn ($query) => $query->ready()])
            ->orderBy('sort_order')
            ->get();

        return view('public.photos.index', [
            'categories' => $categories,
            'popularCategories' => $categories
                ->sortByDesc(fn (Category $category) => [$category->is_featured, $category->media_count])
                ->take(5)
                ->values(),
        ]);
    }

    public function show(Request $request, Category $category, GalleryQuery $gallery): View|JsonResponse
    {
        abort_unless($category->is_active, 404);

        $category->load(['children' => fn ($query) => $query->active()->orderBy('sort_order'), 'parent']);
        $media = $gallery->paginate($category);

        if ($request->wantsJson()) {
            return $this->jsonPage($media);
        }

        $related = Category::query()
            ->active()
            ->where('id', '!=', $category->id)
            ->when(
                $category->parent_id,
                fn ($query) => $query->where('parent_id', $category->parent_id),
                fn ($query) => $query->whereNull('parent_id'),
            )
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        return view('public.photos.show', [
            'category' => $category,
            'media' => $media,
            'related' => $related,
        ]);
    }

    public function featured(Request $request, GalleryQuery $gallery): JsonResponse
    {
        $collection = $request->string('collection')->toString();

        return $this->jsonPage($gallery->paginate(
            collection: $collection !== '' ? $collection : null,
            featuredOnly: true,
        ));
    }

    private function jsonPage($media): JsonResponse
    {
        return response()->json([
            'html' => view('public.gallery.items', ['media' => $media])->render(),
            'next_page' => $media->hasMorePages() ? $media->currentPage() + 1 : null,
            'has_more' => $media->hasMorePages(),
        ]);
    }
}
