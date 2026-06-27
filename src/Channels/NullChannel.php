<?php

namespace Whilesmart\Outreach\Channels;

use Whilesmart\Outreach\Contracts\OutreachChannel;
use Whilesmart\Outreach\Models\Delivery;
use Whilesmart\Outreach\Support\RenderedMessage;

/**
 * Default channel: accepts the delivery without sending anywhere. The host
 * binds a real channel (email, push, ...) for production use.
 */
class NullChannel implements OutreachChannel
{
    public function key(): string
    {
        return 'null';
    }

    public function deliver(Delivery $delivery, RenderedMessage $message): void
    {
        // No transport. The dispatcher records the delivery as sent.
    }
}
