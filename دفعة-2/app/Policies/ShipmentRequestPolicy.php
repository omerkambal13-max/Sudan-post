<?php

namespace App\Policies;

use App\Models\ShipmentRequest;
use App\Models\User;

class ShipmentRequestPolicy
{
    public function view(User $user, ShipmentRequest $shipmentRequest): bool
    {
        return (int) $shipmentRequest->customer_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->hasPermission('shipments.create');
    }
}
