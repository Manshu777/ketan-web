<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Services\ActivityLogger;
use App\Services\ImageProcessor;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function __construct(private ImageProcessor $images, private ActivityLogger $activity)
    {
        $this->authorizeResource(HeroSlide::class, 'heroSlide');
    }

    public function index(): View
    {
        return view('admin.hero.index', [
            'slides' => HeroSlide::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.hero.form', [
            'slide' => new HeroSlide([
                'is_active' => true,
                'primary_label' => 'Explore Portfolio',
                'primary_url' => '/photos',
                'secondary_label' => 'Book a Shoot',
                'secondary_url' => '/contact',
            ]),
            'photographs' => $this->availablePhotographs(),
            'selectedMediaImageId' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $slide = HeroSlide::query()->create($this->payload($request));
        $this->activity->log('hero.created', $slide);

        return redirect()->route('admin.hero-slides.edit', $slide)->with('status', 'Slide created.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        $photographs = $this->availablePhotographs();

        return view('admin.hero.form', [
            'slide' => $heroSlide,
            'photographs' => $photographs,
            'selectedMediaImageId' => $photographs
                ->first(fn (Media $media): bool => in_array($heroSlide->image_path, $media->variants ?? [], true))
                ?->id,
        ]);
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->update($this->payload($request, $heroSlide));
        $this->activity->log('hero.updated', $heroSlide);

        return redirect()->route('admin.hero-slides.edit', $heroSlide)->with('status', 'Slide updated.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->delete();
        $this->activity->log('hero.deleted', $heroSlide);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide deleted.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $this->authorize('update', new HeroSlide);
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:hero_slides,id'],
        ]);

        foreach (array_values($data['ids']) as $position => $id) {
            HeroSlide::query()->whereKey($id)->update(['sort_order' => $position + 1]);
        }

        return response()->json(['ok' => true]);
    }

    private function payload(Request $request, ?HeroSlide $slide = null): array
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:160'],
            'heading' => ['nullable', 'string', 'max:220'],
            'description' => ['nullable', 'string', 'max:2000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'primary_label' => ['nullable', 'string', 'max:80'],
            'primary_url' => ['nullable', 'string', 'max:255'],
            'secondary_label' => ['nullable', 'string', 'max:80'],
            'secondary_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'media_image_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id')->where(fn ($query) => $query
                    ->where('type', 'image')
                    ->where('status', 'ready')
                    ->where('is_active', true)
                    ->whereNull('deleted_at')),
            ],
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.(int) config('studio.max_upload_kb')],
            'mobile_image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.(int) config('studio.max_upload_kb')],
        ]);

        $payload = [
            'eyebrow' => $data['eyebrow'] ?? null,
            'heading' => $data['heading'] ?? null,
            'description' => $data['description'] ?? null,
            'alt_text' => $data['alt_text'] ?? null,
            'primary_label' => $data['primary_label'] ?? null,
            'primary_url' => $data['primary_url'] ?? null,
            'secondary_label' => $data['secondary_label'] ?? null,
            'secondary_url' => $data['secondary_url'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'image_path' => $slide?->image_path,
            'mobile_image_path' => $slide?->mobile_image_path,
        ];

        if (filled($data['media_image_id'] ?? null)) {
            $media = Media::query()->ready()->images()->findOrFail($data['media_image_id']);
            $payload['image_path'] = $this->images->largestPath(['variants' => $media->variants ?? []]);
            $payload['alt_text'] = $payload['alt_text'] ?: $media->alt_text;
        }

        if ($request->file('image')) {
            $payload['image_path'] = $this->images->largestPath($this->images->store($request->file('image'), 'hero'));
        }

        if ($request->file('mobile_image')) {
            $payload['mobile_image_path'] = $this->images->largestPath($this->images->store($request->file('mobile_image'), 'hero'));
        }

        return $payload;
    }

    /** @return Collection<int, Media> */
    private function availablePhotographs(): Collection
    {
        return Media::query()
            ->ready()
            ->images()
            ->latest()
            ->get(['id', 'title', 'alt_text', 'variants']);
    }
}
