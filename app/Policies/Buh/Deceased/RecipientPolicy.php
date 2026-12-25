<?php

namespace App\Policies\Buh\Deceased;

use App\Models\Base\User;
use App\Models\Buh\Deceased\Recipient;

class RecipientPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('deceased_worker');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('deceased_worker');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Recipient $recipient): bool
    {
        return $user->hasPermission('deceased_worker');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Recipient $recipient): bool
    {
        return $user->hasPermission('deceased_worker');
    }
}
