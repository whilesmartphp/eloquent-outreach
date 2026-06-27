<?php

namespace Whilesmart\Outreach\Renderers;

use Illuminate\Database\Eloquent\Model;
use Whilesmart\Outreach\Contracts\MessageRenderer;
use Whilesmart\Outreach\Models\Outreach;
use Whilesmart\Outreach\Support\RenderedMessage;

/**
 * Default renderer: replaces {{attribute}} tokens with the recipient's own
 * attributes and addresses to the recipient's email. Hosts bind their own
 * renderer when they need richer templating or a different destination.
 */
class AttributeMessageRenderer implements MessageRenderer
{
    public function render(Outreach $outreach, Model $recipient): RenderedMessage
    {
        $to = (string) ($recipient->getAttribute('email') ?? $recipient->getKey());

        return new RenderedMessage(
            $to,
            $outreach->subject !== null ? $this->personalize($outreach->subject, $recipient) : null,
            $this->personalize((string) $outreach->body, $recipient),
            $outreach->cta_label,
            $outreach->cta_url,
        );
    }

    private function personalize(string $text, Model $recipient): string
    {
        return preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function (array $match) use ($recipient) {
            $value = $recipient->getAttribute($match[1]);

            return $value === null ? '' : (string) $value;
        }, $text);
    }
}
