<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediaUpdateRequest;
use App\Http\Requests\Admin\MediaUploadRequest;
use App\Models\Category;
use App\Models\Media;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function __construct(private MediaService $media, private ActivityLogger $activity)
    {
        $this->authorizeResource(Media::class, 'media');
    }

    public function index(Request $request): View
    {
        $query = Media::query()->images()->with('categories');

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        if ($search = $request->string('q')->toString()) {
            $query->where(fn ($inner) => $inner->where('title', 'like', "%{$search}%")->orWhere('alt_text', 'like', "%{$search}%"));
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', fn ($categories) => $categories->where('categories.id', $request->integer('category')));
        }

        if ($request->boolean('featured')) {
            $query->featured();
        }

        if ($request->boolean('sample')) {
            $query->where('is_sample', true);
        }

        return view('admin.media.index', [
            'photographs' => $query->orderBy('sort_order')->latest()->paginate(24)->withQueryString(),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.media.form', [
            'photograph' => new Media(['is_active' => true, 'type' => 'image']),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(MediaUploadRequest $request): RedirectResponse|JsonResponse
    {
        $this->media->storeImages($request->file('files', []), $request->validated());

        if ($request->ajax()) {
            return response()->json(['redirect' => route('admin.media.index')]);
        }

        return redirect()->route('admin.media.index')->with('status', 'Photographs uploaded.');
    }

    public function edit(Media $media): View
    {
        abort_unless($media->type === 'image', 404);

        return view('admin.media.form', [
            'photograph' => $media->load('categories'),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(MediaUpdateRequest $request, Media $media): RedirectResponse
    {
        $this->media->updateImage($media, $request->validated(), $request->file('replacement'));

        return redirect()->route('admin.media.edit', $media)->with('status', 'Photograph updated.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        $media->delete();
        $this->activity->log('media.deleted', $media, ['title' => $media->title]);

        return redirect()->route('admin.media.index')->with('status', 'Photograph moved to the archive.');
    }

    public function restore(int $media): RedirectResponse
    {
        $record = Media::onlyTrashed()->findOrFail($media);
        $this->authorize('update', $record);
        $record->restore();

        return back()->with('status', 'Photograph restored.');
    }

    public function forceDestroy(int $media): RedirectResponse
    {
        $record = Media::withTrashed()->findOrFail($media);
        $this->authorize('delete', $record);
        $this->media->forceDelete($record);

        return redirect()->route('admin.media.index')->with('status', 'Photograph permanently deleted.');
    }

    public function original(Media $media): StreamedResponse
    {
        $this->authorize('view', $media);
        abort_unless($media->original_path, 404);

        return Storage::disk($media->original_disk)->download(
            $media->original_path,
            Str::slug($media->title).'.'.($media->extension ?: 'jpg'),
        );
    }

    public function bulk(Request $request): RedirectResponse
    {
        $this->authorize('update', new Media);
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:feature,unfeature,activate,deactivate,delete,assign,move'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
        ]);

        $count = $this->media->bulk($data['ids'], $data['action'], $data['category_ids'] ?? []);
        $noun = $count === 1 ? 'photograph' : 'photographs';
        $status = $data['action'] === 'delete'
            ? $count.' '.$noun.' moved to the archive.'
            : $count.' '.$noun.' updated.';

        return back()->with('status', $status);
    }
}
