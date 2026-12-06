<?php

namespace App\Policies;

use App\Models\Stage;
use App\Models\User;

/**
 * Only the head of sales manages the pipeline stages.
 */
class StagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isHead();
    }

    public function view(User $user, Stage $stage): bool
    {
        return $user->isHead();
    }

    public function create(User $user): bool
    {
        return $user->isHead();
    }

    public function update(User $user, Stage $stage): bool
    {
        return $user->isHead();
    }

    public function delete(User $user, Stage $stage): bool
    {
        return $user->isHead() && ! $stage->deals()->exists();
    }
}
