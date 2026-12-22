<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('channel_id');
            $table->string('name', 150);
            $table->boolean('is_open')->default(false);
            $table->tinyInteger('user_level')->default(1);
            $table->integer('max_users')->default(0);
            $table->timestamps();

            $table->foreign('channel_id')->references('id')->on('channels');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
