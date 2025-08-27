<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Memory;
use App\Enums\UserRole;

class MemoryPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::superadmin, UserRole::admin, UserRole::operator, UserRole::customer], true);
    }

    public function view(User $user, Memory $memory): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $memory->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Memory $memory): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $memory->user_id === $user->id;
    }

    public function delete(User $user, Memory $memory): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $memory->user_id === $user->id;
    }
}
