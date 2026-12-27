<?php

namespace Database\Seeders;

use App\Models\SectionContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class RefreshOrganizationStructureSeeder extends Seeder
{
    public function run(): void
    {
        $imagePath = 'ecms/organization/struktur-organisasi-revisi.webp';

        if (! Storage::disk('public')->exists($imagePath)) {
            return;
        }

        SectionContent::query()->updateOrCreate(
            ['section' => 'struktur_organisasi', 'key' => 'struktur_image'],
            ['value' => $imagePath, 'type' => 'image']
        );
    }
}
