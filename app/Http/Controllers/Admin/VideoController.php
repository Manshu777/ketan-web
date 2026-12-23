<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VideoRequest;
use App\Models\Category;
use App\Models\Media;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function __construct(private MediaService $media, private ActivityLogger $activity)
    {
        $this->authorizeResource(Media::class, 'video');
    }

    public function index(Request $request): View
    {
        $query = Media::query()->videos()->with('categories');

        if ($search = $request->string('q')->toString()) {
            $query->where('title', 'like', "%{$search}%");
        }

        return view('admin.videos.index', [
            'videos' => $query->orderBy('sort_order')->latest()->paginate(24)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.videos.form', [
            'video' => new Media(['type' => 'video', 'video_provider' => 'youtube', 'is_active' => true]),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(VideoRequest $request): RedirectResponse
    {
        $video = $this->media->storeVideo($request->validated(), $request->file('video'), $request->file('thumbnail'));

        return redirect()->route('admin.videos.edit', $video)->with('status', 'Video saved.');
    }

    public function edit(Media $video): View
    {
        abort_unless($video->isVideo(), 404);

        return view('admin.videos.form', [
            'video' => $video->load('categories'),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(VideoRequest $request, Media $video): RedirectResponse
    {
        abort_unless($video->isVideo(), 404);
        $this->media->updateVideo($video, $request->validated(), $request->file('video'), $request->file('thumbnail'));

        return redirect()->route('admin.videos.edit', $video)->with('status', 'Video updated.');
    }

    public function destroy(Media $video): RedirectResponse
    {
        abort_unless($video->isVideo(), 404);
        $video->delete();
        $this->activity->log('video.deleted', $video, ['title' => $video->title]);

        return redirect()->route('admin.videos.index')->with('status', 'Video archived.');
    }
}
