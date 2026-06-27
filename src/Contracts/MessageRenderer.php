<?php

namespace Whilesmart\Outreach\Contracts;

use Illuminate\Database\Eloquent\Model;
use Whilesmart\Outreach\Models\Outreach;
use Whilesmart\Outreach\Support\RenderedMessage;

/**
 * Renders an outreach for a single recipient: resolves the destination address
 * and personalizes the content. The host owns how its recipients are addressed
 * and personalized, so this never assumes a recipient shape.
 */
interface MessageRenderer
{
    public function render(Outreach $outreach, Model $recipient): RenderedMessage;
}
