<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Backwards-compatible command name retained from the earlier demo-content
 * setup. It now imports the official data supplied by the school.
 */
class DemoTestimonialsGallerySeeder extends Seeder
{
    public function run(): void
    {
        $this->call(OfficialKbAisyiyahDataSeeder::class);
    }
}
