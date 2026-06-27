<?php

namespace Whilesmart\Outreach;

use Illuminate\Support\ServiceProvider;
use Whilesmart\Outreach\Audiences\NullAudienceResolver;
use Whilesmart\Outreach\Channels\NullChannel;
use Whilesmart\Outreach\Contracts\AudienceResolver;
use Whilesmart\Outreach\Contracts\MessageRenderer;
use Whilesmart\Outreach\Contracts\OutreachChannel;
use Whilesmart\Outreach\Renderers\AttributeMessageRenderer;

class OutreachServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/outreach.php', 'outreach');

        // Host apps bind their own implementations (an email channel, a segment
        // resolver, a templated renderer). Without them, outreach resolves to
        // nobody and sends nowhere, which keeps the package safe by default.
        $this->app->bindIf(AudienceResolver::class, NullAudienceResolver::class);
        $this->app->bindIf(MessageRenderer::class, AttributeMessageRenderer::class);
        $this->app->bindIf(OutreachChannel::class, NullChannel::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__.'/../config/outreach.php' => config_path('outreach.php'),
        ], 'outreach-config');

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'outreach-migrations');
    }
}
