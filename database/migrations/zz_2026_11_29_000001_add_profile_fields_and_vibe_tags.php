<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('profile_photo_path')->nullable();
            $table->text('bio')->nullable();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->json('vibe_tags')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('vibe_tags');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['profile_photo_path', 'bio']);
        });
    }
};
