<?php

namespace Whilesmart\Outreach\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Whilesmart\Outreach\Database\Factories\DeliveryFactory;
use Whilesmart\Outreach\Enums\DeliveryStatus;

class Delivery extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => DeliveryStatus::class,
        'sent_at' => 'datetime',
        'opened_at' => 'datetime',
    ];

    public function getTable(): string
    {
        return config('outreach.deliveries_table', 'outreach_deliveries');
    }

    public function outreach(): BelongsTo
    {
        return $this->belongsTo(Outreach::class, 'outreach_id');
    }

    /** The targeted recipient (polymorphic). */
    public function recipient(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function newFactory(): DeliveryFactory
    {
        return DeliveryFactory::new();
    }
}
