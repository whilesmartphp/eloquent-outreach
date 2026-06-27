<?php

namespace Tests\Support;

use Illuminate\Database\Eloquent\Model;
use Whilesmart\Outreach\Traits\SendsOutreach;

class Member extends Model
{
    use SendsOutreach;

    protected $guarded = [];
}
