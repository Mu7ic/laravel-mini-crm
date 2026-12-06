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

    /**
     * On the public demo the team is read-only, so nobody can lock others out by changing a password.
     */
    public function create(User $user): bool
    {
        return $user->isHead() && ! self::isDemo();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isHead() && ! self::isDemo();
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isHead() && ! $model->is($user) && ! self::isDemo();
    }

    private static function isDemo(): bool
    {
        return config('crm.demo') === true;
    }
}
