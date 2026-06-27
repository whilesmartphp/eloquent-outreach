<?php

namespace Whilesmart\Outreach\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * Turns an outreach's audience criteria into the recipient models it targets.
 * The package never queries the host's data; the host resolves its own
 * segments ("inactive 30d", "country = X", an explicit list).
 */
interface AudienceResolver
{
    /**
     * @param  array<string, mixed>  $audience
     * @return iterable<Model>
     */
    public function resolve(array $audience): iterable;
}
