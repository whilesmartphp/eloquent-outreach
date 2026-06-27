<?php

namespace Whilesmart\Outreach\Support;

/**
 * A message rendered for one recipient: the resolved destination plus the
 * personalized content a channel needs to deliver it.
 */
class RenderedMessage
{
    public function __construct(
        public readonly string $to,
        public readonly ?string $subject,
        public readonly string $body,
        public readonly ?string $ctaLabel = null,
        public readonly ?string $ctaUrl = null,
    ) {}
}
