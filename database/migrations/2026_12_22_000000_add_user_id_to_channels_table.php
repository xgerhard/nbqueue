<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Existing installs got this column by hand, before it had a migration.
        if (Schema::hasColumn('channels', 'user_id')) {
            return;
        }

        Schema::table('channels', function (Blueprint $table) {
            $table->unsignedInteger('user_id')->nullable()->index();
        });
    }
};
