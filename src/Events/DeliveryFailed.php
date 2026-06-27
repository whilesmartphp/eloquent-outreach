<?php

namespace Whilesmart\Outreach\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Throwable;
use Whilesmart\Outreach\Models\Delivery;

class DeliveryFailed
{
    use Dispatchable;

    public function __construct(public Delivery $delivery, public Throwable $exception) {}
}
