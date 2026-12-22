<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // No down(): on MySQL the foreign keys of a fresh install use these indexes, so they can't be dropped.
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->index(['provider_id', 'provider']));
        Schema::table('channels', fn (Blueprint $table) => $table->index('user_id'));
        Schema::table('queues', fn (Blueprint $table) => $table->index('channel_id'));
        Schema::table('queue_users', fn (Blueprint $table) => $table->index('queue_id'));
    }
};
