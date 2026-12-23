<?php

namespace App\Policies;

use App\Models\User;

class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageContent();
    }

    public function view(User $user, mixed $model = null): bool
    {
        return $user->canManageContent();
    }

    public function create(User $user): bool
    {
        return $user->canManageContent();
    }

    public function update(User $user, mixed $model = null): bool
    {
        return $user->canManageContent();
    }

    public function delete(User $user, mixed $model = null): bool
    {
        return $user->canManageContent();
    }
}
