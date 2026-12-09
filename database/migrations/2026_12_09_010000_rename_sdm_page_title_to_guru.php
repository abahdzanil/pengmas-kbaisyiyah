<?php

use App\Models\SectionContent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The "Sumber Daya Manusia" page is now called "Guru". Its heading lives
 * in section_contents, so it's renamed here — but only while it still
 * holds the original default, so a title the admin already changed by
 * hand is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('section_contents')
            ->where('section', 'sdm')
            ->where('key', 'page_title')
            ->where('value', 'Sumber Daya Manusia')
            ->update(['value' => 'Guru', 'updated_at' => now()]);

        // A query-builder update skips the model's saved() hook, so the
        // cached section (SectionContent::forSection) has to be dropped here.
        SectionContent::forget('sdm');
    }

    public function down(): void
    {
        DB::table('section_contents')
            ->where('section', 'sdm')
            ->where('key', 'page_title')
            ->where('value', 'Guru')
            ->update(['value' => 'Sumber Daya Manusia', 'updated_at' => now()]);

        SectionContent::forget('sdm');
    }
};
