<?php

namespace App\Policies;

use App\Models\User;

/**
 * Only the head of sales manages the team.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isHead();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isHead();
    }

    public function create(User $user): bool
    {
        return $user->isHead();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isHead();
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isHead() && ! $model->is($user);
    }
}
