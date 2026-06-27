<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('outreach.deliveries_table', 'outreach_deliveries'), function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('outreach_id')->index();
            $table->morphs('recipient');

            $table->string('to')->nullable();
            $table->string('status')->default('queued')->index();
            $table->text('error')->nullable();
            $table->datetime('sent_at')->nullable();
            $table->datetime('opened_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('outreach.deliveries_table', 'outreach_deliveries'));
    }
};
