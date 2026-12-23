<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Media;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'categories' => Category::query()->count(),
                'photographs' => Media::query()->images()->count(),
                'videos' => Media::query()->videos()->count(),
                'enquiries' => Enquiry::query()->count(),
                'new_enquiries' => Enquiry::query()->where('status', 'new')->count(),
                'featured' => Media::query()->images()->featured()->count(),
            ],
            'recentMedia' => Media::query()->latest()->limit(6)->get(),
            'recentEnquiries' => Enquiry::query()->latest()->limit(6)->get(),
            'months' => Enquiry::monthlyCounts(),
            'storage' => (int) Media::query()->sum('size'),
            'sampleMedia' => Media::query()->where('is_sample', true)->count(),
            'sampleTestimonials' => Testimonial::query()->where('is_sample', true)->count(),
        ]);
    }
}
