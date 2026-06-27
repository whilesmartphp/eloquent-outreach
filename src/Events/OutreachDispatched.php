<?php

namespace Whilesmart\Outreach\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Whilesmart\Outreach\Models\Outreach;

class OutreachDispatched
{
    use Dispatchable;

    public function __construct(public Outreach $outreach) {}
}
