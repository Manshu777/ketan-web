<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\ActivityLogger;
use App\Services\ImageProcessor;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function edit(): View
    {
        $this->authorize('update', Page::query()->firstOrNew(['key' => 'about']));

        return view('admin.about.edit', [
            'page' => Page::query()->firstOrCreate(
                ['key' => 'about'],
                ['title' => 'About', 'slug' => 'about', 'content' => []],
            ),
        ]);
    }

    public function update(Request $request, ImageProcessor $images, ActivityLogger $activity, Site $site): RedirectResponse
    {
        $page = Page::query()->firstOrCreate(['key' => 'about'], ['title' => 'About', 'slug' => 'about', 'content' => []]);
        $this->authorize('update', $page);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'content' => ['nullable', 'array'],
            'content.*' => ['nullable', 'string', 'max:12000'],
            'portrait' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.(int) config('studio.max_upload_kb')],
            'banner' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.(int) config('studio.max_upload_kb')],
        ]);

        $content = array_merge($page->content ?? [], $data['content'] ?? []);

        if ($request->file('portrait')) {
            $content['portrait_path'] = $images->largestPath($images->store($request->file('portrait'), 'about'));
        }

        if ($request->file('banner')) {
            $content['banner_path'] = $images->largestPath($images->store($request->file('banner'), 'about'));
        }

        $page->update([
            'title' => $data['title'],
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'content' => $content,
        ]);

        if (! empty($data['owner_name'])) {
            \App\Models\Setting::query()->updateOrCreate(
                ['key' => 'owner_name'],
                ['group' => 'about', 'value' => $data['owner_name']],
            );
            $site->flush();
        }

        $activity->log('about.updated', $page);

        return back()->with('status', 'About page updated.');
    }
}
