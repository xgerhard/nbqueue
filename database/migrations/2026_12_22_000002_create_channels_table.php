<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('channels', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('provider', 100);
            $table->string('provider_id', 100);
            $table->integer('user_id')->nullable();
            $table->integer('active')->default(0)->comment('Id of the active queue');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('channels');
    }
};
