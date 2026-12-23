<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Page;
use App\Models\TeamMember;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $page = Page::query()->where('key', 'about')->first();

        return view('public.about', [
            'page' => $page,
            'team' => TeamMember::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'behindTheScenes' => Media::query()->ready()->images()->where('is_behind_the_scenes', true)->orderBy('sort_order')->limit(8)->get(),
            'featured' => Media::query()->ready()->images()->featured()->orderBy('sort_order')->limit(6)->get(),
        ]);
    }

    public function privacy(): View
    {
        return view('public.legal', [
            'page' => Page::query()->where('key', 'privacy')->first(),
        ]);
    }

    public function terms(): View
    {
        return view('public.legal', [
            'page' => Page::query()->where('key', 'terms')->first(),
        ]);
    }
}
