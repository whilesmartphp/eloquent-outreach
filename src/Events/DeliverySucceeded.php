<?php

namespace Whilesmart\Outreach\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Whilesmart\Outreach\Models\Delivery;

class DeliverySucceeded
{
    use Dispatchable;

    public function __construct(public Delivery $delivery) {}
}
