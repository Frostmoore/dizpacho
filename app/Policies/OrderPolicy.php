<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;
use App\Enums\UserRole;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::superadmin, UserRole::admin, UserRole::operator], true);
    }

    public function view(User $user, Order $order): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator && $user->company_id === $order->company_id;
    }

    public function create(User $user): bool
    {
        // operator può creare ordini SOLO per la propria company (verifica in controller)
        return in_array($user->role, [UserRole::superadmin, UserRole::admin, UserRole::operator], true);
    }

    public function update(User $user, Order $order): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator && $user->company_id === $order->company_id;
    }

    public function delete(User $user, Order $order): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator && $user->company_id === $order->company_id;
    }
}
