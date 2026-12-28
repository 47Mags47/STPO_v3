<?php

namespace App\Policies\Payment;

use App\Models\Base\User;

class BankReportPolicyArchive
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return user()->hasPermission('payment_admin');
    }
}
