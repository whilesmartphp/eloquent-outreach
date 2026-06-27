<?php

namespace Tests\Support;

use Whilesmart\Outreach\Contracts\AudienceResolver;

class AllMembersResolver implements AudienceResolver
{
    public function resolve(array $audience): iterable
    {
        return Member::all();
    }
}
