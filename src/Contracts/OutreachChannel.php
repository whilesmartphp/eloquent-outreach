<?php

namespace Whilesmart\Outreach\Contracts;

use Whilesmart\Outreach\Models\Delivery;
use Whilesmart\Outreach\Support\RenderedMessage;

/**
 * Delivers a rendered message over a transport (email, push, in-app). The
 * package stays transport-neutral: the host binds a channel per key and does
 * the actual sending. Throwing marks the delivery failed.
 */
interface OutreachChannel
{
    /** The channel key this handles, matching Outreach::$channel (e.g. "email"). */
    public function key(): string;

    public function deliver(Delivery $delivery, RenderedMessage $message): void;
}
