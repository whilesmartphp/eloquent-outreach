<?php

return [
    'outreaches_table' => env('OUTREACH_OUTREACHES_TABLE', 'outreaches'),
    'deliveries_table' => env('OUTREACH_DELIVERIES_TABLE', 'outreach_deliveries'),

    // Default channel key used when an outreach does not name one. The host
    // binds an OutreachChannel for each key it supports (email, push, ...).
    'default_channel' => env('OUTREACH_DEFAULT_CHANNEL', 'email'),
];
