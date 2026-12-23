<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Support\Site;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareSiteData
{
    public function handle(Request $request, Closure $next): Response
    {
        $site = app(Site::class);

        View::share('site', $site);
        View::share('navigation', $site->navigation());
        View::share('socialLinks', $site->socialLinks());
        View::share('bookingCategories', Category::query()
            ->active()
            ->withCount(['media' => fn ($query) => $query->ready()])
            ->orderByDesc('is_featured')
            ->orderByDesc('media_count')
            ->orderBy('sort_order')
            ->limit(5)
            ->get());

        return $next($request);
    }
}
