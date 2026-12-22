<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Existing installs got these tables by hand, before they had a migration.
        if (! Schema::hasTable('o_auth_providers')) {
            Schema::create('o_auth_providers', function (Blueprint $table) {
                $table->increments('id');
                $table->timestamps();
                $table->string('name', 100);
                $table->string('client_id');
                $table->string('client_secret');
                $table->string('auth_url')->nullable();
                $table->string('token_url');
                $table->string('scope')->nullable();
                $table->string('redirect_url')->nullable();
                $table->string('local_redirect')->nullable();
            });
        }

        if (! Schema::hasTable('o_auth_sessions')) {
            Schema::create('o_auth_sessions', function (Blueprint $table) {
                $table->increments('id');
                $table->timestamps();
                $table->unsignedInteger('provider_id')->index();
                $table->text('access_token');
                $table->text('refresh_token')->nullable();
                $table->dateTime('expires_in');
                $table->dateTime('refresh_expires_in')->nullable();
            });
        }
    }
};
