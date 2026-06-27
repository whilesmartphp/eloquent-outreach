<?php

namespace Whilesmart\Outreach\Enums;

enum DeliveryStatus: string
{
    case Queued = 'queued';
    case Sent = 'sent';
    case Failed = 'failed';
    case Opened = 'opened';
    case Bounced = 'bounced';

    /**
     * @return string[]
     */
    public static function values(): array
    {
        return array_map(fn (self $c) => $c->value, self::cases());
    }
}
