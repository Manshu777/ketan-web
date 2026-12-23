<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Services\ActivityLogger;
use App\Services\ImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', TeamMember::class);

        return view('admin.team.index', [
            'members' => TeamMember::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', TeamMember::class);

        return view('admin.team.form', ['member' => new TeamMember(['is_active' => true])]);
    }

    public function store(Request $request, ImageProcessor $images, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('create', TeamMember::class);
        $member = TeamMember::query()->create($this->payload($request, $images));
        $activity->log('team.created', $member);

        return redirect()->route('admin.team.edit', $member)->with('status', 'Team member added.');
    }

    public function edit(TeamMember $teamMember): View
    {
        $this->authorize('update', $teamMember);

        return view('admin.team.form', ['member' => $teamMember]);
    }

    public function update(Request $request, TeamMember $teamMember, ImageProcessor $images, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('update', $teamMember);
        $teamMember->update($this->payload($request, $images, $teamMember));
        $activity->log('team.updated', $teamMember);

        return back()->with('status', 'Team member updated.');
    }

    public function destroy(TeamMember $teamMember, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('delete', $teamMember);
        $teamMember->delete();
        $activity->log('team.deleted', $teamMember);

        return redirect()->route('admin.team.index')->with('status', 'Team member removed.');
    }

    private function payload(Request $request, ImageProcessor $images, ?TeamMember $member = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.(int) config('studio.max_upload_kb')],
        ]);

        $photo = $member?->photo_path;

        if ($request->file('photo')) {
            $photo = $images->largestPath($images->store($request->file('photo'), 'team'));
        }

        return [
            'name' => $data['name'],
            'role' => $data['role'] ?? null,
            'bio' => $data['bio'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'photo_path' => $photo,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
