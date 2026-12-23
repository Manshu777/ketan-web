<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\HomepageSection;
use App\Models\Media;
use App\Models\Page;
use App\Models\Service;
use App\Models\Testimonial;
use App\Services\GalleryQuery;
use App\Services\InstagramFeed;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request, GalleryQuery $gallery, InstagramFeed $instagram)
    {
        $collection = $request->string('collection')->toString();
        $collection = $collection !== '' ? $collection : null;

        return view('public.home', [
            'sections' => HomepageSection::query()->orderBy('sort_order')->get()->keyBy('key'),
            'slides' => HeroSlide::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'homeCategories' => Category::query()->active()->where('show_on_homepage', true)->orderBy('homepage_order')->orderBy('name')->get(),
            'portfolioFilters' => Category::query()->active()->roots()->orderBy('sort_order')->get()->filter(function (Category $category) {
                return Media::query()->ready()->images()->featured()->whereHas(
                    'categories',
                    fn ($categories) => $categories->whereIn('categories.id', $category->selfAndDescendantIds()),
                )->exists();
            })->values(),
            'portfolio' => $gallery->paginate(collection: $collection, featuredOnly: true, path: route('gallery.featured')),
            'collection' => $collection,
            'films' => Media::query()->ready()->videos()->orderByDesc('is_featured')->orderBy('sort_order')->limit(6)->get(),
            'testimonials' => Testimonial::query()->where('is_approved', true)->orderBy('sort_order')->orderByDesc('id')->get(),
            'services' => Service::query()->active()->with('category')->orderBy('sort_order')->get(),
            'instagramPosts' => $instagram->posts(),
            'instagramMedia' => Media::query()->ready()->images()->where('show_in_instagram', true)->orderBy('sort_order')->limit(8)->get(),
            'aboutPage' => Page::query()->where('key', 'about')->first(),
        ]);
    }
}
