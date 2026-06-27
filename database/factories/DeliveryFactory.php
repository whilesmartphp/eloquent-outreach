<?php

namespace Whilesmart\Outreach\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Whilesmart\Outreach\Enums\DeliveryStatus;
use Whilesmart\Outreach\Models\Delivery;

class DeliveryFactory extends Factory
{
    protected $model = Delivery::class;

    public function definition(): array
    {
        return [
            'outreach_id' => null,
            'recipient_type' => null,
            'recipient_id' => null,
            'to' => $this->faker->safeEmail(),
            'status' => DeliveryStatus::Queued->value,
        ];
    }
}
