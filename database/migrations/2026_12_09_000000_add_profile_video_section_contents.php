<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the home page's profile-video rows to section_contents on sites
 * that were seeded before the section existed. The admin can only save
 * rows that already exist, and re-running EcmsSeeder on a live site would
 * reset other content, so the rows are created here instead. Existing
 * rows are never touched (insertOrIgnore on the unique section+key).
 */
return new class extends Migration
{
    /**
     * @return array<string, array{0: ?string, 1: string}>
     */
    private function rows(): array
    {
        return [
            'video_eyebrow' => ['Video Profil', 'text'],
            'video_title' => ["Mengenal KB 'Aisyiyah 2 Dau Lebih Dekat", 'text'],
            'profile_video' => [null, 'video'],
        ];
    }

    public function up(): void
    {
        $now = now();

        DB::table('section_contents')->insertOrIgnore(
            collect($this->rows())->map(fn ($row, $key) => [
                'section' => 'home',
                'key' => $key,
                'value' => $row[0],
                'type' => $row[1],
                'created_at' => $now,
                'updated_at' => $now,
            ])->values()->all()
        );
    }

    public function down(): void
    {
        DB::table('section_contents')
            ->where('section', 'home')
            ->whereIn('key', array_keys($this->rows()))
            ->delete();
    }
};
