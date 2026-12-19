<?php

namespace Database\Seeders;

use App\Models\Photo;
use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class AdditionalGalleryProgramsSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'angklung',
                'title' => 'Kegiatan Angklung',
                'description' => 'Kegiatan angklung mengenalkan anak pada musik dan alat musik tradisional melalui dokumentasi kegiatan sekolah.',
                'image_path' => 'ecms/gallery/angklung-1.webp',
                'sort_order' => 4,
                'body' => '<p>Kegiatan angklung menjadi salah satu kegiatan yang didokumentasikan di KB Aisyiyah 2 Dau. Anak berkenalan dengan bunyi dan alat musik angklung dalam suasana belajar bersama.</p><h2>Dokumentasi kegiatan</h2><p>Halaman ini menampilkan foto-foto kegiatan angklung dari galeri sekolah. Informasi mengenai jadwal dan pelaksanaan kegiatan dapat ditanyakan langsung kepada pihak sekolah.</p>',
            ],
            [
                'slug' => 'hizbul-wathan',
                'title' => 'Hizbul Wathan',
                'description' => 'Kegiatan Hizbul Wathan yang ditampilkan dalam dokumentasi galeri KB Aisyiyah 2 Dau.',
                'image_path' => 'ecms/gallery/hizbul-wathan-1.webp',
                'sort_order' => 5,
                'body' => '<p>Galeri KB Aisyiyah 2 Dau memuat dokumentasi kegiatan Hizbul Wathan. Foto-foto tersebut memperlihatkan kegiatan yang diikuti anak-anak bersama pendamping.</p><h2>Dokumentasi kegiatan</h2><p>Informasi rinci mengenai bentuk kegiatan, jadwal, dan pelaksanaannya dapat dikonfirmasi kepada pihak sekolah.</p>',
            ],
            [
                'slug' => 'tari',
                'title' => 'Kegiatan Tari',
                'description' => 'Kegiatan tari siswa yang tercatat dalam dokumentasi galeri sekolah.',
                'image_path' => 'ecms/gallery/tari.webp',
                'sort_order' => 6,
                'body' => '<p>Kegiatan tari merupakan salah satu kegiatan siswa yang didokumentasikan oleh KB Aisyiyah 2 Dau. Halaman ini menyajikan foto kegiatan yang tersedia di galeri sekolah.</p><h2>Dokumentasi kegiatan</h2><p>Untuk informasi tentang jadwal dan materi kegiatan tari, silakan menghubungi pihak sekolah.</p>',
            ],
            [
                'slug' => 'renang',
                'title' => 'Kegiatan Renang',
                'description' => 'Kegiatan renang yang ditampilkan dalam dokumentasi kegiatan KB Aisyiyah 2 Dau.',
                'image_path' => 'ecms/gallery/renang.webp',
                'sort_order' => 7,
                'body' => '<p>Galeri sekolah memuat dokumentasi kegiatan renang siswa KB Aisyiyah 2 Dau. Kegiatan ini ditampilkan sebagai bagian dari aktivitas anak yang tercatat di sekolah.</p><h2>Dokumentasi kegiatan</h2><p>Informasi mengenai jadwal, lokasi, dan ketentuan kegiatan dapat diperoleh dengan menghubungi pihak sekolah.</p>',
            ],
            [
                'slug' => 'mewarnai',
                'title' => 'Kegiatan Mewarnai',
                'description' => 'Kegiatan mewarnai memberi ruang bagi anak untuk berekspresi melalui warna, sesuai dokumentasi galeri sekolah.',
                'image_path' => 'ecms/gallery/mewarnai.webp',
                'sort_order' => 8,
                'body' => '<p>Kegiatan mewarnai tercatat dalam galeri KB Aisyiyah 2 Dau. Melalui kegiatan ini, anak dapat berekspresi menggunakan warna dan membuat karya sesuai pendampingan guru.</p><h2>Dokumentasi kegiatan</h2><p>Foto kegiatan mewarnai yang tersedia dapat dilihat pada galeri di halaman ini.</p>',
            ],
        ];

        foreach ($programs as $attributes) {
            $existing = Program::withTrashed()->where('slug', $attributes['slug'])->first();
            if (! Storage::disk('public')->exists($attributes['image_path'])) {
                $attributes['image_path'] = $existing?->image_path;
            }

            $program = Program::withTrashed()->updateOrCreate(
                ['slug' => $attributes['slug']],
                $attributes + ['status' => 'published']
            );

            if ($program->trashed()) {
                $program->restore();
            }
        }

        $photoProgramByCaption = [
            'Ekstrakurikuler Angklung · Dokumentasi 1' => 'angklung',
            'Ekstrakurikuler Angklung · Dokumentasi 2' => 'angklung',
            'Ekstrakurikuler Hizbul Wathan · Dokumentasi 1' => 'hizbul-wathan',
            'Ekstrakurikuler Hizbul Wathan · Dokumentasi 2' => 'hizbul-wathan',
            'Ekstrakurikuler Tari' => 'tari',
            'Ekstrakurikuler Renang' => 'renang',
            'Kegiatan Mewarnai' => 'mewarnai',
        ];

        $programIds = Program::query()
            ->whereIn('slug', array_unique(array_values($photoProgramByCaption)))
            ->pluck('id', 'slug');

        Photo::query()
            ->whereIn('caption', array_keys($photoProgramByCaption))
            ->get()
            ->each(function (Photo $photo) use ($photoProgramByCaption, $programIds): void {
                $slug = $photoProgramByCaption[$photo->caption];
                $photo->update(['program_id' => $programIds[$slug] ?? null]);
            });
    }
}
