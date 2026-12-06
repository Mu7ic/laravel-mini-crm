<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

/**
 * The client base is shared: everyone sees it, the owner and the head of sales edit it.
 */
class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Company $company): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Company $company): bool
    {
        return $user->isHead() || $company->owner_id === null || $company->owner_id === $user->getKey();
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->isHead();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isHead();
    }
}
