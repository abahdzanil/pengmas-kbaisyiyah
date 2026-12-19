<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->longText('body')->nullable()->after('description');
        });

        $usedSlugs = [];

        DB::table('programs')->orderBy('id')->get(['id', 'title', 'description'])->each(function ($program) use (&$usedSlugs): void {
            $baseSlug = Str::slug($program->title) ?: "program-{$program->id}";
            $slug = $baseSlug;
            $suffix = 2;

            while (isset($usedSlugs[$slug])) {
                $slug = "{$baseSlug}-{$suffix}";
                $suffix++;
            }

            $usedSlugs[$slug] = true;

            DB::table('programs')->where('id', $program->id)->update([
                'slug' => $slug,
                'body' => '<p>'.e($program->description).'</p>',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'body']);
        });
    }
};
