<?php

namespace Tests\Support;

use Whilesmart\Outreach\Contracts\OutreachChannel;
use Whilesmart\Outreach\Models\Delivery;
use Whilesmart\Outreach\Support\RenderedMessage;

class RecordingChannel implements OutreachChannel
{
    /** @var RenderedMessage[] */
    public static array $messages = [];

    public function key(): string
    {
        return 'email';
    }

    public function deliver(Delivery $delivery, RenderedMessage $message): void
    {
        self::$messages[] = $message;
    }
}
