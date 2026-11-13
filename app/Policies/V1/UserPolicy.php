<?php

namespace App\Policies\V1;

use App\Models\User;

class UserPolicy
{
    public function store(User $user): bool
    {
        return $user->is_manager;
    }

    public function update(User $user, User $model): bool
    {
        return $user->is_manager;
    }

    public function replace(User $user, User $model): bool
    {
        return $user->is_manager;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->is_manager;
    }
}