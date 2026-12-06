<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

/**
 * A manager works with their own deals; the head of sales with all of them.
 */
class DealPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Deal $deal): bool
    {
        return $user->isHead() || $deal->owner_id === $user->getKey();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Deal $deal): bool
    {
        return $this->view($user, $deal);
    }

    public function delete(User $user, Deal $deal): bool
    {
        return $user->isHead();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isHead();
    }

    /**
     * Only the head of sales hands deals over to another manager.
     */
    public function reassign(User $user): bool
    {
        return $user->isHead();
    }
}
