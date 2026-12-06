<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

/**
 * The client base is shared: everyone sees it, the owner and the head of sales edit it.
 */
class ContactPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Contact $contact): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Contact $contact): bool
    {
        return $user->isHead() || $contact->owner_id === null || $contact->owner_id === $user->getKey();
    }

    public function delete(User $user, Contact $contact): bool
    {
        return $user->isHead();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isHead();
    }
}
