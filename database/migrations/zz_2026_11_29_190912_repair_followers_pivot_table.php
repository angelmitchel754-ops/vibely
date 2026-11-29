<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('followers')) {
            if (Schema::hasTable('follows')) {
                throw new RuntimeException('Both follows and followers tables exist; reconcile them before migrating.');
            }

            return;
        }

        if (Schema::hasTable('follows')) {
            Schema::rename('follows', 'followers');

            return;
        }

        Schema::create('followers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('follower_id');
            $table->unsignedBigInteger('following_id');
            $table->timestamps();
            $table->unique(['follower_id', 'following_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep the repaired pivot table; reverting would break follow lookups.
    }
};
