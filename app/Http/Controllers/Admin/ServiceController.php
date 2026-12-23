<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Services\ImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Service::class);

        return view('admin.services.index', [
            'services' => Service::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Service::class);

        return view('admin.services.form', [
            'service' => new Service(['is_active' => true, 'cta_label' => 'Enquire']),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, ImageProcessor $images, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('create', Service::class);
        $service = Service::query()->create($this->payload($request, $images));
        $activity->log('service.created', $service);

        return redirect()->route('admin.services.edit', $service)->with('status', 'Service saved.');
    }

    public function edit(Service $service): View
    {
        $this->authorize('update', $service);

        return view('admin.services.form', [
            'service' => $service,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Service $service, ImageProcessor $images, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('update', $service);
        $service->update($this->payload($request, $images, $service));
        $activity->log('service.updated', $service);

        return back()->with('status', 'Service updated.');
    }

    public function destroy(Service $service, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('delete', $service);
        $service->delete();
        $activity->log('service.deleted', $service);

        return redirect()->route('admin.services.index')->with('status', 'Service removed.');
    }

    private function payload(Request $request, ImageProcessor $images, ?Service $service = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:4000'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.(int) config('studio.max_upload_kb')],
        ]);

        $image = $service?->image_path;

        if ($request->file('image')) {
            $image = $images->largestPath($images->store($request->file('image'), 'services'));
        }

        return [
            'title' => $data['title'],
            'slug' => Service::uniqueSlug($data['title'], $service?->id),
            'description' => $data['description'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'cta_label' => $data['cta_label'] ?? 'Enquire',
            'cta_url' => $data['cta_url'] ?? '/contact',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'image_path' => $image,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
