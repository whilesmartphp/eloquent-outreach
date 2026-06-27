<?php

namespace Whilesmart\Outreach\Audiences;

use Whilesmart\Outreach\Contracts\AudienceResolver;

/**
 * Default resolver: targets nobody. The host binds a resolver that turns its
 * own segment criteria into recipients.
 */
class NullAudienceResolver implements AudienceResolver
{
    public function resolve(array $audience): iterable
    {
        return [];
    }
}
