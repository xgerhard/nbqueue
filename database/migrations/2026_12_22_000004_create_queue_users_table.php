<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_users', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('queue_id');
            $table->integer('user_id');
            $table->string('message', 150);
            $table->tinyInteger('user_level')->default(1);
            $table->timestamps();

            $table->foreign('queue_id')->references('id')->on('queues');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_users');
    }
};
