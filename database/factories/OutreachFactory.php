<?php

namespace Whilesmart\Outreach\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Whilesmart\Outreach\Enums\OutreachStatus;
use Whilesmart\Outreach\Models\Outreach;

class OutreachFactory extends Factory
{
    protected $model = Outreach::class;

    public function definition(): array
    {
        return [
            'channel' => 'email',
            'subject' => $this->faker->sentence(4),
            'body' => $this->faker->paragraph(),
            'cta_label' => null,
            'cta_url' => null,
            'audience' => ['type' => 'all'],
            'status' => OutreachStatus::Draft->value,
        ];
    }
}
