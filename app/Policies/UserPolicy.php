<?php

namespace App\Policies;

use App\Enums\Permission as P;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(P::UsersManage->value);
    }

    public function create(User $user): bool
    {
        return $user->can(P::UsersManage->value);
    }

    public function update(User $user, User $target): bool
    {
        return $user->can(P::UsersManage->value);
    }

    /** Admins cannot lock themselves out or demote themselves. */
    public function changeRoleOrStatus(User $user, User $target): bool
    {
        return $user->can(P::UsersManage->value) && $user->id !== $target->id;
    }
}
