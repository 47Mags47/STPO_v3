<?php

namespace App\Policies\Payment;

use App\Models\Base\User;
use App\Models\Payment\BankReport;

class BankReportPolicy
{
    public function viewAny(User $user): bool
    {
        return user()->hasPermission('payment_admin');
    }

    public function create(User $user): bool
    {
        return user()->hasPermission('payment_admin');
    }

    public function delete(User $user, BankReport $bankReport): bool
    {
        return user()->hasPermission('payment_admin');
    }

    public function reform(User $user, BankReport $bankReport): bool
    {
        return user()->hasPermission('payment_admin');
    }
}
