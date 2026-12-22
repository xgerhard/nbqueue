<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('o_auth_providers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 75);
            $table->string('client_id');
            $table->string('client_secret');
            $table->string('auth_url')->nullable();
            $table->string('token_url');
            $table->string('scope')->nullable();
            $table->string('redirect_url')->nullable();
            $table->string('local_redirect', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('o_auth_sessions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('provider_id');
            $table->string('access_token', 400);
            $table->string('refresh_token', 400)->nullable();
            $table->dateTime('expires_in');
            $table->dateTime('refresh_expires_in')->nullable();
            $table->timestamps();

            $table->foreign('provider_id')->references('id')->on('o_auth_providers');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('o_auth_sessions');
        Schema::dropIfExists('o_auth_providers');
    }
};
