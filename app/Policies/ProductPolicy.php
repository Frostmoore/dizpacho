<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;
use App\Enums\UserRole;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::superadmin, UserRole::admin, UserRole::operator], true);
    }

    public function view(User $user, Product $product): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator
            && $user->company_id
            && in_array((int)$user->company_id, array_map('intval', $product->companies ?? []), true);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::superadmin, UserRole::admin, UserRole::operator], true);
    }

    public function update(User $user, Product $product): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator
            && $user->company_id
            && in_array((int)$user->company_id, array_map('intval', $product->companies ?? []), true);
    }

    public function delete(User $user, Product $product): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator
            && $user->company_id
            && in_array((int)$user->company_id, array_map('intval', $product->companies ?? []), true);
    }
}
