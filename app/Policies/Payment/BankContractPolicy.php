<?php

namespace App\Policies\Payment;

use App\Models\Base\User;
use App\Models\Payment\BankContract;

class BankContractPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return user()->hasPermission('payment_admin');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return user()->hasPermission('payment_admin');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BankContract $bankContract): bool
    {
        return user()->hasPermission('payment_admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BankContract $bankContract): bool
    {
        return user()->hasPermission('payment_admin');
    }
}
