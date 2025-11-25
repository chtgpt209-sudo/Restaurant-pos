<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('kitchen', function ($user) {
    return in_array($user->role, ['chef', 'manager', 'owner']);
});

Broadcast::channel('pos.{tableId}', function ($user, $tableId) {
    return in_array($user->role, ['waiter', 'cashier', 'manager', 'owner']);
});