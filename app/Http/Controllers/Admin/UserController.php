<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        return view('admin.users.index', [
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.form', ['account' => new User(['role' => 'editor'])]);
    }

    public function store(Request $request, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('create', User::class);
        $data = $this->validated($request);
        $account = User::query()->create($data);
        $activity->log('user.created', $account, ['email' => $account->email, 'role' => $account->role]);

        return redirect()->route('admin.users.edit', $account)->with('status', 'Account created.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('admin.users.form', ['account' => $user]);
    }

    public function update(Request $request, User $user, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('update', $user);
        $data = $this->validated($request, $user);

        if ($user->isAdmin() && $data['role'] !== 'admin' && User::query()->where('role', 'admin')->where('id', '!=', $user->id)->doesntExist()) {
            throw ValidationException::withMessages([
                'role' => 'The website needs at least one administrator.',
            ]);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        $activity->log('user.updated', $user, ['role' => $user->role]);

        return back()->with('status', 'Account updated.');
    }

    public function destroy(User $user, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($user->isAdmin() && User::query()->where('role', 'admin')->where('id', '!=', $user->id)->doesntExist()) {
            throw ValidationException::withMessages([
                'user' => 'The website needs at least one administrator.',
            ]);
        }

        $user->delete();
        $activity->log('user.deleted', null, ['email' => $user->email]);

        return redirect()->route('admin.users.index')->with('status', 'Account removed.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', 'in:admin,editor'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ]);

        return $data;
    }
}
