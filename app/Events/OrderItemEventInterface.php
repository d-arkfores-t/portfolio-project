<?php

namespace App\Events;

use App\Models\OrderItem;

interface OrderItemEventInterface
{
    public function getOrderItem(): OrderItem;
}
