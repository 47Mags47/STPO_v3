<?php

namespace App\Policies\Administrate;

use App\Models\Administrate\Payment;
use App\Models\Base\User;

class PaymentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if(request()->ajax() and !request()->inertia())
            return true;

        return $user->hasPermission('payments_administrate');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('payments_administrate');
    }

    /**
     * Determine whether the user can view model.
     */
    public function view(User $user, Payment $payment): bool
    {
        return $user->hasPermission('payments_administrate');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Payment $payment): bool
    {
        return $user->hasPermission('payments_administrate');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Payment $payment): bool
    {
        return $user->hasPermission('payments_administrate');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Payment $payment): bool
    {
        return $user->hasPermission('payments_administrate');
    }
}
