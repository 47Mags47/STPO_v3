<?php

namespace App\Policies\Payment;

use App\Models\Payment\PaymentFile;
use App\Models\Base\User;

class PaymentFilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('payment_admin') or $user->hasPermission('payment_worker');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('payment_admin') or $user->hasPermission('payment_worker');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PaymentFile $paymentFile): bool
    {
        return
            $user->hasPermission('payment_admin')
            or (
                $user->hasPermission('payment_worker')
                and user()->divisions()->where('id', $paymentFile->division_id)->exists()
            );
    }
}
