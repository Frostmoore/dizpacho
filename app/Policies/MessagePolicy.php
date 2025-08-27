<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Message;
use App\Enums\UserRole;

class MessagePolicy
{
    public function viewAny(User $user): bool
    {
        // operator può vedere i messaggi degli utenti della propria company (filtra in query)
        return in_array($user->role, [UserRole::superadmin, UserRole::admin, UserRole::operator, UserRole::customer], true);
    }

    public function view(User $user, Message $message): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        if ($message->user_id === $user->id) return true; // proprietario

        // operator: può vedere messaggi di utenti della sua company
        if ($user->role === UserRole::operator && $user->company_id) {
            return optional($message->user)->company_id === $user->company_id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        // chiunque loggato può inviare/registrare un messaggio proprio
        return true;
    }

    public function update(User $user, Message $message): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $message->user_id === $user->id;
    }

    public function delete(User $user, Message $message): bool
    {
        if (in_array($user->role, [UserRole::superadmin, UserRole::admin], true)) return true;
        return $message->user_id === $user->id;
    }
}
