<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ActivityLogger;
use App\Services\ImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Testimonial::class);

        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::query()->orderBy('sort_order')->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Testimonial::class);

        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['is_approved' => true, 'rating' => 5]),
        ]);
    }

    public function store(Request $request, ImageProcessor $images, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('create', Testimonial::class);
        $testimonial = Testimonial::query()->create($this->payload($request, $images));
        $activity->log('testimonial.created', $testimonial);

        return redirect()->route('admin.testimonials.edit', $testimonial)->with('status', 'Testimonial saved.');
    }

    public function edit(Testimonial $testimonial): View
    {
        $this->authorize('update', $testimonial);

        return view('admin.testimonials.form', ['testimonial' => $testimonial]);
    }

    public function update(Request $request, Testimonial $testimonial, ImageProcessor $images, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('update', $testimonial);
        $testimonial->update($this->payload($request, $images, $testimonial));
        $activity->log('testimonial.updated', $testimonial);

        return back()->with('status', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('delete', $testimonial);
        $testimonial->delete();
        $activity->log('testimonial.deleted', $testimonial);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimonial removed.');
    }

    private function payload(Request $request, ImageProcessor $images, ?Testimonial $testimonial = null): array
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'review' => ['required', 'string', 'max:3000'],
            'event_type' => ['nullable', 'string', 'max:120'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.(int) config('studio.max_upload_kb')],
        ]);

        $photo = $testimonial?->client_photo;

        if ($request->file('photo')) {
            $photo = $images->largestPath($images->store($request->file('photo'), 'testimonials'));
        }

        return [
            'client_name' => $data['client_name'],
            'review' => $data['review'],
            'event_type' => $data['event_type'] ?? null,
            'rating' => $data['rating'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'client_photo' => $photo,
            'is_approved' => $request->boolean('is_approved'),
            'is_featured' => $request->boolean('is_featured'),
            'is_sample' => $request->boolean('is_sample'),
        ];
    }
}
