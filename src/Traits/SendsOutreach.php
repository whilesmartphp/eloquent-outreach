<?php

namespace Whilesmart\Outreach\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Whilesmart\Outreach\Models\Outreach;

/**
 * Add to the model that owns/sends outreaches (an admin user, an account).
 */
trait SendsOutreach
{
    public function outreaches(): MorphMany
    {
        return $this->morphMany(Outreach::class, 'owner');
    }
}
