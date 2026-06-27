<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('outreach.outreaches_table', 'outreaches'), function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('owner');
            $table->nullableMorphs('campaign');

            $table->string('channel')->default('email');
            $table->string('subject')->nullable();
            $table->text('body');
            $table->string('cta_label')->nullable();
            $table->string('cta_url', 2048)->nullable();

            $table->json('audience')->nullable();
            $table->string('status')->default('draft')->index();
            $table->datetime('scheduled_at')->nullable();
            $table->json('stats')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('outreach.outreaches_table', 'outreaches'));
    }
};
