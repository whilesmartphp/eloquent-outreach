<?php

namespace Whilesmart\Outreach\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Whilesmart\Outreach\Database\Factories\OutreachFactory;
use Whilesmart\Outreach\Enums\OutreachStatus;

class Outreach extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'audience' => 'array',
        'stats' => 'array',
        'metadata' => 'array',
        'scheduled_at' => 'datetime',
        'status' => OutreachStatus::class,
    ];

    public function getTable(): string
    {
        return config('outreach.outreaches_table', 'outreaches');
    }

    /** The sender/creator (optional, polymorphic). */
    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    /** The optional parent campaign this outreach belongs to. */
    public function campaign(): MorphTo
    {
        return $this->morphTo();
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class, 'outreach_id');
    }

    protected static function newFactory(): OutreachFactory
    {
        return OutreachFactory::new();
    }
}
