<?php

namespace Tests\Support;

use RuntimeException;
use Whilesmart\Outreach\Contracts\OutreachChannel;
use Whilesmart\Outreach\Models\Delivery;
use Whilesmart\Outreach\Support\RenderedMessage;

class ThrowingChannel implements OutreachChannel
{
    public function key(): string
    {
        return 'email';
    }

    public function deliver(Delivery $delivery, RenderedMessage $message): void
    {
        throw new RuntimeException('transport down');
    }
}
