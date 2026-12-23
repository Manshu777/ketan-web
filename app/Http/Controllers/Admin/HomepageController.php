<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function edit(): View
    {
        $this->authorize('viewAny', HomepageSection::class);

        return view('admin.homepage.edit', [
            'sections' => HomepageSection::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('update', new HomepageSection);
        $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.eyebrow' => ['nullable', 'string', 'max:160'],
            'sections.*.heading' => ['nullable', 'string', 'max:255'],
            'sections.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:100'],
            'sections.*.content' => ['nullable', 'array'],
            'sections.*.content.*' => ['nullable', 'string', 'max:8000'],
        ]);

        foreach (HomepageSection::query()->get() as $section) {
            $payload = $request->input('sections.'.$section->key, []);
            $section->update([
                'eyebrow' => $payload['eyebrow'] ?? null,
                'heading' => $payload['heading'] ?? null,
                'sort_order' => (int) ($payload['sort_order'] ?? $section->sort_order),
                'is_enabled' => $request->boolean('sections.'.$section->key.'.is_enabled'),
                'content' => array_merge($section->content ?? [], $payload['content'] ?? []),
            ]);
        }

        $activity->log('homepage.updated');

        return back()->with('status', 'Homepage updated.');
    }
}
