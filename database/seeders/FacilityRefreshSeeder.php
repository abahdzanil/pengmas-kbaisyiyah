<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class FacilityRefreshSeeder extends Seeder
{
    public function run(): void
    {
        Facility::query()->whereIn('title', [
            'Saung Belajar', 'Area Bermain', 'Pagar Sekolah',
            'Day Care', 'Pemeriksaan Kesehatan',
            'Ruang Bermain Indoor', 'Area Bermain Outdoor', 'Ruang Mengaji',
            'Alat Permainan Edukatif', 'Mushola', 'Toilet Ramah Anak', 'Pojok Baca',
            'Ruang Makan & Cuci Tangan', 'Lingkungan Sekolah',
        ])->update(['status' => 'draft']);

        $facilities = [
            [
                'title' => 'Area Pembelajaran Digital',
                'description' => 'Area belajar dengan media digital yang digunakan untuk kegiatan mengaji dan salat bersama.',
                'detail' => 'Area pembelajaran digital ini digunakan sebagai media bantu saat anak mengikuti kegiatan mengaji dan salat bersama. Foto menunjukkan layar digital yang tersedia di ruang kegiatan sekolah.',
                'image_path' => 'ecms/facilities/area-pembelajaran-digital.webp',
                'gallery_images' => [],
            ],
            [
                'title' => 'Arena Bermain Hijau',
                'description' => 'Area luar ruang dengan lingkungan hijau untuk bermain dan beraktivitas.',
                'detail' => 'Arena bermain hijau memberi anak ruang untuk beraktivitas di luar kelas dan berinteraksi dengan lingkungan sekolah. Penggunaan area mengikuti pendampingan guru dan kegiatan yang sedang berlangsung.',
                'image_path' => 'ecms/facilities/arena-bermain-hijau.webp',
                'gallery_images' => [],
            ],
            [
                'title' => 'Arena Bermain Outdoor untuk Motorik Kasar',
                'description' => 'Area bermain luar ruang dengan alat permainan untuk melatih gerak dan motorik kasar anak.',
                'detail' => 'Arena bermain outdoor dilengkapi beberapa alat permainan seperti ayunan dan perosotan. Kegiatan bermain di area ini memberi kesempatan kepada anak untuk bergerak aktif dan melatih keterampilan motorik kasar dengan pendampingan.',
                'image_path' => 'ecms/facilities/arena-bermain-motorik-1.webp',
                'gallery_images' => ['ecms/facilities/arena-bermain-motorik-2.webp'],
            ],
            [
                'title' => 'Fasilitas PID untuk Pembelajaran',
                'description' => 'Perangkat PID digunakan sebagai media interaktif untuk mendukung kegiatan pembelajaran.',
                'detail' => 'Dokumentasi menunjukkan guru mendampingi anak menggunakan perangkat PID dalam kegiatan belajar. Media ini membantu penyampaian materi secara visual dan interaktif.',
                'image_path' => 'ecms/facilities/pid-pembelajaran.webp',
                'gallery_images' => [],
            ],
            [
                'title' => 'Kolam Budidaya Lele',
                'description' => 'Kolam budidaya lele menjadi sarana mengenalkan anak pada hewan dan cara merawatnya.',
                'detail' => 'Sekolah memiliki kolam budidaya lele yang dapat digunakan sebagai media pengenalan hewan. Anak dapat belajar mengamati dan mengenal perawatan hewan sesuai kegiatan yang didampingi guru.',
                'image_path' => 'ecms/facilities/kolam-budidaya-lele.webp',
                'gallery_images' => [],
            ],
            [
                'title' => 'Ruang Kelas untuk Belajar',
                'description' => 'Ruang kelas digunakan untuk kegiatan belajar dan bermain bersama di dalam ruangan.',
                'detail' => 'Ruang kelas menjadi tempat anak mengikuti kegiatan belajar bersama guru. Penataan ruang dan media belajar mendukung aktivitas anak di dalam kelas.',
                'image_path' => 'ecms/facilities/ruang-kelas.webp',
                'gallery_images' => [],
            ],
            [
                'title' => 'Ruang Daycare',
                'description' => 'Ruang daycare menyediakan area untuk anak beristirahat dan mengikuti layanan setelah kegiatan sekolah.',
                'detail' => 'Ruang daycare digunakan dalam layanan pendampingan anak setelah kegiatan sekolah. Dokumentasi menunjukkan area istirahat yang disiapkan untuk anak.',
                'image_path' => 'ecms/facilities/ruang-daycare.webp',
                'gallery_images' => [],
            ],
            [
                'title' => 'Ruang Kantor Guru',
                'description' => 'Ruang kantor guru digunakan untuk mendukung kegiatan kerja dan koordinasi para pendidik.',
                'detail' => 'Ruang kantor guru merupakan ruang kerja dan koordinasi pendidik KB Aisyiyah 2 Dau. Area ini mendukung persiapan kegiatan belajar dan kebutuhan administrasi sekolah.',
                'image_path' => 'ecms/facilities/ruang-kantor-guru.webp',
                'gallery_images' => [],
            ],
        ];

        foreach ($facilities as $index => $attributes) {
            $existing = Facility::withTrashed()->where('title', $attributes['title'])->first();
            $imagePath = $attributes['image_path'];
            $attributes['image_path'] = Storage::disk('public')->exists($imagePath)
                ? $imagePath
                : $existing?->image_path;

            $attributes['gallery_images'] = collect($attributes['gallery_images'])
                ->filter(fn (string $path): bool => Storage::disk('public')->exists($path))
                ->values()
                ->all();

            $facility = Facility::withTrashed()->updateOrCreate(
                ['title' => $attributes['title']],
                $attributes + ['sort_order' => $index + 1, 'status' => 'published']
            );

            if ($facility->trashed()) {
                $facility->restore();
            }
        }
    }
}
