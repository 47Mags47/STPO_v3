<?php

namespace App\Policies\Payment;

use App\Models\Payment\Event;
use App\Models\Base\User;
use App\Models\Payment\PaymentFile;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('payment_admin') or $user->hasPermission('payment_worker');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('payment_admin');
    }

    public function view(User $user): bool
    {
        return user()->can('viewAny', PaymentFile::class);
    }

    public function update(User $user, Event $event): bool
    {
        return $user->hasPermission('payment_admin');
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->hasPermission('payment_admin');
    }
}
