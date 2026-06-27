<?php

namespace Whilesmart\Outreach\Services;

use Throwable;
use Whilesmart\Outreach\Contracts\AudienceResolver;
use Whilesmart\Outreach\Contracts\MessageRenderer;
use Whilesmart\Outreach\Contracts\OutreachChannel;
use Whilesmart\Outreach\Enums\DeliveryStatus;
use Whilesmart\Outreach\Enums\OutreachStatus;
use Whilesmart\Outreach\Events\DeliveryFailed;
use Whilesmart\Outreach\Events\DeliverySucceeded;
use Whilesmart\Outreach\Events\OutreachDispatched;
use Whilesmart\Outreach\Models\Outreach;

class OutreachDispatcher
{
    public function __construct(
        protected AudienceResolver $audienceResolver,
        protected MessageRenderer $renderer,
        protected OutreachChannel $channel,
    ) {}

    /**
     * Resolve the audience, create a delivery per recipient, render and send
     * each through the bound channel, and roll the results up onto the outreach.
     */
    public function dispatch(Outreach $outreach): Outreach
    {
        $outreach->update(['status' => OutreachStatus::Sending]);

        $sent = 0;
        $failed = 0;
        $total = 0;

        foreach ($this->audienceResolver->resolve($outreach->audience ?? []) as $recipient) {
            $total++;
            $delivery = $outreach->deliveries()->create([
                'recipient_type' => $recipient->getMorphClass(),
                'recipient_id' => $recipient->getKey(),
                'status' => DeliveryStatus::Queued,
            ]);

            try {
                $message = $this->renderer->render($outreach, $recipient);
                $delivery->update(['to' => $message->to]);
                $this->channel->deliver($delivery, $message);
                $delivery->update(['status' => DeliveryStatus::Sent, 'sent_at' => now()]);
                DeliverySucceeded::dispatch($delivery);
                $sent++;
            } catch (Throwable $e) {
                $delivery->update(['status' => DeliveryStatus::Failed, 'error' => $e->getMessage()]);
                DeliveryFailed::dispatch($delivery, $e);
                $failed++;
            }
        }

        $outreach->update([
            'status' => ($sent === 0 && $failed > 0) ? OutreachStatus::Failed : OutreachStatus::Sent,
            'stats' => ['recipients' => $total, 'sent' => $sent, 'failed' => $failed, 'opened' => 0],
        ]);

        OutreachDispatched::dispatch($outreach->refresh());

        return $outreach;
    }
}
