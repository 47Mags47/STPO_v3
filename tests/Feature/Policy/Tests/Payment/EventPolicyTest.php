<?php

namespace Tests\Feature\Policy\Tests\Payment;

use App\Models\Payment\Event;
use Tests\Feature\Policy\Cases\PolicyTestCase;

class EventPolicyTest
extends PolicyTestCase
{
    public string $modelClass = Event::class;
    public array $permissions = [
        'viewAny'       => ['payment_admin'],
        'create'        => ['payment_admin'],
        'delete'        => ['payment_admin'],
    ];

    public bool $hasView = false;
    public bool $hasUpdate = false;
    public bool $hasRestore = false;
    public bool $hasForceDelete = false;

    public ?string $route = 'payment.events';
}
