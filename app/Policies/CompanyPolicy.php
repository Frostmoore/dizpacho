<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Company;
use App\Enums\UserRole;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::superadmin, UserRole::admin, UserRole::operator], true);
    }

    public function view(User $user, Company $company): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator && $user->company_id === $company->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::superadmin, UserRole::admin], true);
    }

    public function update(User $user, Company $company): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $user->role === UserRole::operator && $user->company_id === $company->id;
    }

    public function delete(User $user, Company $company): bool
    {
        return in_array($user->role, [UserRole::superadmin, UserRole::admin], true);
    }
}
