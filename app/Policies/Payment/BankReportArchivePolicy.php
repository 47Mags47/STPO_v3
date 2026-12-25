<?php

namespace App\Policies\Payment;

use App\Models\Base\User;

class BankReportArchivePolicy
{
    public function create(User $user) {
        return $user->hasPermission('payment_admin');
    }
}
