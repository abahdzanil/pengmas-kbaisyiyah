<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lets the admin pick which gallery photo fills the small activity card
 * over the home hero, instead of it always being the newest photo of the
 * "Kegiatan Harian" category. Defaults to false, so existing photos and
 * the current card are unchanged until one is ticked.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->boolean('is_home_activity')->default(false)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->dropColumn('is_home_activity');
        });
    }
};
