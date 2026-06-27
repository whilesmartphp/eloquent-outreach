<?php

namespace Tests\Feature;

use Tests\Support\AllMembersResolver;
use Tests\Support\Member;
use Tests\Support\RecordingChannel;
use Tests\Support\ThrowingChannel;
use Tests\TestCase;
use Whilesmart\Outreach\Contracts\AudienceResolver;
use Whilesmart\Outreach\Contracts\OutreachChannel;
use Whilesmart\Outreach\Enums\DeliveryStatus;
use Whilesmart\Outreach\Enums\OutreachStatus;
use Whilesmart\Outreach\Models\Outreach;
use Whilesmart\Outreach\Services\OutreachDispatcher;

class DispatchOutreachTest extends TestCase
{
    public function test_it_personalizes_and_records_a_delivery_per_recipient(): void
    {
        RecordingChannel::$messages = [];
        $this->app->bind(AudienceResolver::class, AllMembersResolver::class);
        $this->app->bind(OutreachChannel::class, RecordingChannel::class);

        Member::create(['first_name' => 'Ada', 'email' => 'ada@example.com']);
        Member::create(['first_name' => 'Bo', 'email' => 'bo@example.com']);

        $outreach = Outreach::factory()->create([
            'subject' => 'Hi {{first_name}}',
            'body' => 'Welcome {{first_name}}',
            'channel' => 'email',
        ]);

        $result = app(OutreachDispatcher::class)->dispatch($outreach);

        $this->assertSame(OutreachStatus::Sent, $result->status);
        $this->assertSame(2, $result->stats['recipients']);
        $this->assertSame(2, $result->stats['sent']);
        $this->assertCount(2, $outreach->deliveries);
        $this->assertSame(DeliveryStatus::Sent, $outreach->deliveries()->first()->status);

        $subjects = array_map(fn ($message) => $message->subject, RecordingChannel::$messages);
        $this->assertContains('Hi Ada', $subjects);
        $this->assertContains('Hi Bo', $subjects);

        $this->assertEqualsCanonicalizing(
            ['ada@example.com', 'bo@example.com'],
            $outreach->deliveries->pluck('to')->all()
        );
    }

    public function test_a_failing_channel_marks_the_delivery_failed(): void
    {
        $this->app->bind(AudienceResolver::class, AllMembersResolver::class);
        $this->app->bind(OutreachChannel::class, ThrowingChannel::class);

        Member::create(['first_name' => 'Ada', 'email' => 'ada@example.com']);

        $outreach = Outreach::factory()->create();
        $result = app(OutreachDispatcher::class)->dispatch($outreach);

        $this->assertSame(OutreachStatus::Failed, $result->status);
        $delivery = $outreach->deliveries()->first();
        $this->assertSame(DeliveryStatus::Failed, $delivery->status);
        $this->assertSame('transport down', $delivery->error);
    }

    public function test_the_default_resolver_targets_nobody(): void
    {
        $outreach = Outreach::factory()->create();
        $result = app(OutreachDispatcher::class)->dispatch($outreach);

        $this->assertSame(0, $result->stats['recipients']);
        $this->assertSame(OutreachStatus::Sent, $result->status);
    }
}
