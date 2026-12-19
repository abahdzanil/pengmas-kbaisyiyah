<?php

namespace Database\Seeders;

use App\Models\EducationHistory;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\GalleryCategory;
use App\Models\MissionPoint;
use App\Models\OrganizationMember;
use App\Models\Photo;
use App\Models\Program;
use App\Models\SectionContent;
use App\Models\SiteSetting;
use App\Models\StaffMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class OfficialKbAisyiyahDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSiteProfile();
        $this->seedPageContent();
        $this->seedDaycareContent();
        $this->seedMission();
        $this->seedFacilities();
        $this->seedOrganization();
        $this->seedStaff();
        $this->seedPrograms();
        $this->seedExtracurriculars();
        $this->seedTestimonials();
        $this->seedGallery();
        $this->call(AdditionalGalleryProgramsSeeder::class);
    }

    private function seedSiteProfile(): void
    {
        SiteSetting::current()->update([
            'site_name' => "KB 'Aisyiyah 2 Dau",
            'tagline' => 'Sekolah Alam Ramah Anak',
            'address' => 'Jl. Margobasuki Kav. Baru No. 1 (Ringin Dermo), RT 01/RW 02, Desa Mulyoagung, Kecamatan Dau, Kabupaten Malang, Jawa Timur 65151',
            'phone' => '0822 2040 8877',
            'phone_name' => 'Bu Luluk',
            'phone_secondary' => null,
            'phone_secondary_name' => null,
            'email' => 'assakinah1dau@yahoo.com',
            'instagram_handle' => '@kb_aisyiyah2.dau',
            'instagram_url' => 'https://www.instagram.com/kb_aisyiyah2.dau/',
            'maps_embed_url' => 'https://www.google.com/maps?q=KB%20Aisyiyah%202%20Dau%2C%20Mulyoagung%2C%20Malang&output=embed',
            'operational_hours' => 'Senin–Jumat, 08.00–15.00 WIB',
        ]);
    }

    /** @param array<string, array{0: ?string, 1: string}> $content */
    private function putSection(string $section, array $content): void
    {
        foreach ($content as $key => [$value, $type]) {
            if (in_array($type, ['image', 'video'], true) && ! Storage::disk('public')->exists($value)) {
                continue;
            }

            SectionContent::query()->updateOrCreate(
                ['section' => $section, 'key' => $key],
                ['value' => $value, 'type' => $type]
            );
        }
    }

    private function seedPageContent(): void
    {
        $this->putSection('home', [
            'hero_eyebrow' => ['Sekolah Alam Ramah Anak · Dau, Kabupaten Malang', 'text'],
            'hero_title' => ["Tumbuh, Bermain, dan Belajar Bersama KB 'Aisyiyah 2 Dau", 'text'],
            'hero_subtitle' => ["KB 'Aisyiyah 2 Dau adalah lembaga pendidikan nonformal untuk anak usia 2–6 tahun. Berawal sebagai Kelompok Bermain Assakinah pada 2003, sekolah ini mengusung konsep Sekolah Alam Ramah Anak dengan pembelajaran yang menyenangkan dan berpusat pada anak.", 'richtext'],
            'stat_usia_value' => ['2–6 Tahun', 'text'],
            'stat_naungan_value' => ["PCA 'Aisyiyah Dau", 'text'],
            'stat_lokasi_value' => ['Mulyoagung, Dau', 'text'],
            'about_teaser_title' => ["Mengenal KB 'Aisyiyah 2 Dau", 'text'],
            'about_teaser_body' => ["Didirikan pada 2003 dengan nama Kelompok Bermain Assakinah, sekolah ini berganti nama menjadi KB 'Aisyiyah 2 Dau pada 2017. Kegiatan belajar dirancang menyenangkan dan berpusat pada anak, dengan konsep Sekolah Alam Ramah Anak.", 'richtext'],
        ]);

        $this->putSection('about', [
            'page_title' => ["Tentang KB 'Aisyiyah 2 Dau", 'text'],
            'sejarah_eyebrow' => ['Profil Sekolah', 'text'],
            'sejarah_title' => ['Sekolah Alam Ramah Anak Sejak 2003', 'text'],
            'sejarah_paragraf_1' => ["Kelompok Bermain 'Aisyiyah 2 Dau merupakan lembaga pendidikan nonformal di bawah naungan Pimpinan Cabang 'Aisyiyah (PCA) Dau, Majelis PAUD Dasmen. Sekolah berdiri pada 14 Juni 2003 dengan nama Kelompok Bermain Assakinah dan mengusung konsep Sekolah Alam Ramah Anak.", 'richtext'],
            'sejarah_paragraf_2' => ['Pada 2017, nama sekolah berubah menjadi Kelompok Bermain ‘Aisyiyah 2 Dau. Layanan pendidikan ditujukan untuk anak usia 2–6 tahun dengan metode belajar yang menyenangkan dan berpusat pada anak.', 'richtext'],
            'sejarah_paragraf_3' => ['Sekolah berada di Desa Mulyoagung, Kecamatan Dau, Kabupaten Malang, di atas lahan sekitar 600 m². Sekolah juga menyediakan layanan daycare after school dan pemeriksaan kesehatan oleh dokter dari Majelis Kesehatan PCA Dau.', 'richtext'],
            'visi' => ['Mewujudkan anak didik yang berkarakter mandiri, berbudi pekerti Islami, cinta lingkungan, dan cinta pada tanah air.', 'text'],
            'perkembangan_eyebrow' => ['Pembelajaran', 'text'],
            'perkembangan_title' => ['Belajar dengan Pendekatan Ramah Anak', 'text'],
            'fasilitas_eyebrow' => ['Lingkungan Sekolah', 'text'],
            'fasilitas_title' => ['Fasilitas Belajar dan Lingkungan Sekolah', 'text'],
            'ekskul_eyebrow' => ['Ekstrakurikuler', 'text'],
            'ekskul_title' => ['Kegiatan untuk Mengenal Minat dan Pengalaman Baru', 'text'],
            'cta_title' => ['Ingin Mengenal Sekolah Kami?', 'text'],
            'cta_body' => ['Hubungi sekolah untuk bertanya tentang kegiatan, layanan daycare, atau pendaftaran.', 'text'],
            'established_at' => ['14 Juni 2003', 'text'],
            'npsn' => ['69755830', 'text'],
            'accreditation' => ['A', 'text'],
            'school_concept' => ['Sekolah Alam Ramah Anak', 'text'],
        ]);

        $this->putSection('struktur_organisasi', [
            'page_title' => ['Struktur Organisasi Sekolah', 'text'],
            'intro_text' => ["Susunan pengelola KB 'Aisyiyah 2 Dau berdasarkan dokumen struktur organisasi sekolah.", 'richtext'],
            'struktur_image' => ['ecms/organization/struktur-organisasi-revisi.webp', 'image'],
            'image_caption' => ['Struktur organisasi KB Aisyiyah 2 Dau.', 'text'],
            'members_title' => ['Susunan Pengelola', 'text'],
        ]);

        $this->putSection('sdm', [
            'page_title' => ['Guru dan Tenaga Pendidik', 'text'],
            'intro_text' => ["Berikut guru dan pengelola KB 'Aisyiyah 2 Dau. Informasi pelatihan dan riwayat pendidikan dapat dilengkapi melalui panel admin sesuai data sekolah.", 'richtext'],
        ]);

        $this->putSection('contact', [
            'intro_text' => ['Hubungi KB Aisyiyah 2 Dau melalui nomor telepon atau email resmi untuk informasi sekolah, kegiatan, dan pendaftaran.', 'text'],
        ]);

        if (Storage::disk('public')->exists('ecms/profile/video-profile-kb-aisyiyah.mp4')) {
            $this->putSection('home', [
                'profile_video' => ['ecms/profile/video-profile-kb-aisyiyah.mp4', 'video'],
                'video_eyebrow' => ['Video Profil', 'text'],
                'video_title' => ["Mengenal KB 'Aisyiyah 2 Dau", 'text'],
            ]);
        }
    }

    private function seedDaycareContent(): void
    {
        $this->putSection('daycare', [
            'page_title' => ['Daycare After School', 'text'],
            'intro_text' => ["KB 'Aisyiyah 2 Dau menyediakan layanan daycare after school sebagaimana tercantum dalam dokumen profil sekolah.", 'richtext'],
            'about_title' => ['Tentang Layanan Daycare', 'text'],
            'about_body' => ['Dokumen yang dibagikan menyebut adanya layanan daycare after school, tetapi belum menjelaskan jadwal, rentang usia khusus, atau kegiatan hariannya. Orang tua dapat menghubungi sekolah untuk memperoleh keterangan terbaru.', 'richtext'],
            'registration_title' => ['Informasi Pendaftaran Daycare', 'text'],
            'registration_body' => ['Dokumen sumber belum merinci syarat, biaya, ketersediaan tempat, maupun langkah pendaftaran daycare. Silakan hubungi sekolah untuk menanyakan informasi tersebut.', 'richtext'],
        ]);
    }

    private function seedMission(): void
    {
        $missions = [
            'Memberi kesempatan kepada peserta didik untuk memecahkan masalah sederhana secara mandiri.',
            'Membiasakan sikap santun di sekolah dan di rumah serta menciptakan lingkungan sekolah yang Islami.',
            'Menanamkan karakter religius melalui kegiatan salat Duha, salat berjamaah, dan pembacaan surat pendek Al-Qur’an.',
            'Mendekatkan peserta didik dengan lingkungan sekitar dan menumbuhkan kepedulian terhadap sesama serta lingkungan.',
            'Menanamkan sikap berbudaya dan cinta tanah air.',
            'Mengembangkan keterampilan melalui pengalaman belajar yang positif, inovatif, dan berbasis proyek lintas disiplin.',
            'Meningkatkan kompetensi guru melalui pelatihan, lokakarya, dan seminar.',
            'Meningkatkan dan melengkapi sarana prasarana untuk menunjang kegiatan belajar.',
        ];

        foreach ($missions as $index => $content) {
            $point = MissionPoint::query()->where('sort_order', $index + 1)->first() ?? new MissionPoint;
            $point->content = $content;
            $point->sort_order = $index + 1;
            $point->status = 'published';
            $point->save();
        }

        MissionPoint::query()->where('content', 'like', '%Data Dummy%')->update(['status' => 'draft']);
    }

    private function seedFacilities(): void
    {
        $examples = [
            'Ruang Bermain Indoor', 'Area Bermain Outdoor', 'Ruang Mengaji',
            'Alat Permainan Edukatif', 'Mushola', 'Toilet Ramah Anak', 'Pojok Baca',
            'Ruang Makan & Cuci Tangan', 'Lingkungan Sekolah',
        ];
        Facility::query()->whereIn('title', $examples)->update(['status' => 'draft']);

        $facilities = [
            [
                'title' => 'Saung Belajar',
                'description' => 'Bangunan semi permanen yang digunakan sebagai tempat belajar.',
                'image_path' => 'ecms/facilities/saung-belajar.webp',
                'detail' => 'Dalam proposal rehabilitasi sekolah tahun 2026, saung semi permanen didokumentasikan sebagai tempat belajar. Proposal tersebut menyebut kondisi saung membutuhkan perbaikan. Keterangan ini menggambarkan kondisi saat proposal disusun; dokumen tidak mencantumkan status perbaikan terbaru.',
            ],
            [
                'title' => 'Area Bermain',
                'description' => 'Area terbuka sekolah dengan atap yang tercatat perlu diperbaiki.',
                'image_path' => 'ecms/facilities/area-bermain.webp',
                'detail' => 'Proposal rehabilitasi sekolah tahun 2026 memuat foto kondisi atap area bermain dan mengusulkan perbaikannya. Area ini menjadi bagian dari sarana sekolah alam untuk kegiatan bermain anak. Keterangan kondisi mengikuti proposal saat disusun; status perbaikan terbaru tidak tercantum di dokumen.',
            ],
            [
                'title' => 'Pagar Sekolah',
                'description' => 'Pagar semi permanen yang berfungsi sebagai pengaman lingkungan sekolah.',
                'image_path' => 'ecms/facilities/pagar-sekolah.webp',
                'detail' => 'Proposal rehabilitasi sekolah tahun 2026 mencatat pagar semi permanen sebagai sarana pengaman sekolah yang kondisinya perlu diperbaiki demi mendukung keamanan murid. Foto pada halaman ini berasal dari lampiran proposal. Dokumen tidak mencantumkan status perbaikan terbaru.',
            ],
        ];

        foreach ($facilities as $index => $attributes) {
            $existing = Facility::query()->where('title', $attributes['title'])->first();
            $attributes['image_path'] = $this->assetPathOrExisting($attributes['image_path'], $existing?->image_path);

            Facility::query()->updateOrCreate(
                ['title' => $attributes['title']],
                $attributes + ['sort_order' => $index + 1, 'status' => 'published']
            );
        }
    }

    private function seedOrganization(): void
    {
        OrganizationMember::query()->where(function ($query) {
            $query->where('name', 'like', '%Data Contoh%')
                ->orWhere('name', 'like', '%lengkapi%');
        })->update(['status' => 'draft']);

        $members = [
            ['position' => 'Kepala Sekolah', 'name' => 'Luluk Supraptinah, SE'],
            ['position' => 'Bendahara', 'name' => 'Heny Indrawati, S.Pd.I'],
            ['position' => 'Kurikulum', 'name' => 'Andi Dewi, SH'],
            ['position' => 'Kurikulum', 'name' => 'Maria Ulfa, S.Pd.I'],
            ['position' => 'Sekretaris', 'name' => 'Idah Yulistiani, S.Pd.I'],
            ['position' => 'Sarana Prasarana', 'name' => 'Heny Indrawati, S.Pd.I'],
            ['position' => 'Dapur Sehat', 'name' => 'Siti Farida'],
            ['position' => 'SDM', 'name' => 'Andi Dewi, SH'],
            ['position' => 'Ekstrakurikuler', 'name' => 'Dian Rahmawati'],
        ];

        foreach ($members as $index => $attributes) {
            $member = OrganizationMember::query()->firstOrNew($attributes);
            $member->sort_order = $index + 1;
            $member->status = 'published';
            $member->save();
        }
    }

    private function seedStaff(): void
    {
        StaffMember::query()->whereIn('name', [
            'Nama — lengkapi', 'Ibu Nur Aisyah (Data Contoh)',
            'Ibu Rina Fitriyani (Data Contoh)', 'Ibu Maya Safitri (Data Contoh)',
        ])->update(['status' => 'draft']);

        $staff = [
            [
                'name' => 'Luluk Supraptinah, SE', 'role' => 'Kepala Sekolah',
                'photo_path' => 'ecms/staff/luluk-supraptinah.webp', 'joined_year' => '2021',
                'bio' => 'Kepala sekolah KB Aisyiyah 2 Dau. Data sekolah mencatat pendidikan terakhir S-1 Fakultas Ekonomi dan mulai bertugas sebagai guru pada 1 Januari 2021.',
                'degree' => 'S-1 Fakultas Ekonomi',
            ],
            [
                'name' => 'Andi Dewi, SH', 'role' => 'Kurikulum / SDM',
                'photo_path' => 'ecms/staff/andi-dewi.webp', 'joined_year' => null, 'bio' => null,
                'degree' => 'S.H.',
            ],
            [
                'name' => 'Maria Ulfa, S.Pd.I', 'role' => 'Kurikulum',
                'photo_path' => 'ecms/staff/maria-ulfa.webp', 'joined_year' => null, 'bio' => null,
                'degree' => 'S.Pd.I',
            ],
            [
                'name' => 'Heny Indrawati, S.Pd.I', 'role' => 'Bendahara / Sarana Prasarana',
                'photo_path' => 'ecms/staff/heny-indrawati.webp', 'joined_year' => null, 'bio' => null,
                'degree' => 'S.Pd.I',
            ],
            [
                'name' => 'Dian Rahmawati', 'role' => 'Ekstrakurikuler',
                'photo_path' => 'ecms/staff/dian-rahmawati.webp', 'joined_year' => null, 'bio' => null,
                'degree' => null,
            ],
            [
                'name' => 'Idah Yulistiani, S.Pd.I', 'role' => 'Sekretaris',
                'photo_path' => 'ecms/staff/idah-yulistiani.webp', 'joined_year' => null, 'bio' => null,
                'degree' => 'S.Pd.I',
            ],
        ];

        foreach ($staff as $index => $attributes) {
            $existing = StaffMember::query()->where('name', $attributes['name'])->first();
            $member = StaffMember::query()->updateOrCreate(
                ['name' => $attributes['name']],
                [
                    'role' => $attributes['role'],
                    'photo_path' => $this->assetPathOrExisting($attributes['photo_path'], $existing?->photo_path),
                    'joined_year' => $attributes['joined_year'],
                    'bio' => $attributes['bio'],
                    'sort_order' => $index + 1,
                    'status' => 'published',
                ]
            );

            if ($attributes['degree']) {
                EducationHistory::query()->updateOrCreate(
                    ['staff_member_id' => $member->id, 'degree' => $attributes['degree']],
                    ['institution' => 'Tidak tercantum dalam dokumen sumber', 'year' => null]
                );
            }
        }
    }

    private function seedPrograms(): void
    {
        Program::query()->whereIn('title', [
            'Pembiasaan Islami', 'Bermain Sambil Belajar',
            'Motorik Kasar & Halus', 'Sosial Emosional',
        ])->update(['status' => 'draft']);

        $programs = [
            [
                'slug' => 'metode-ummi', 'title' => 'Mengaji Metode Ummi',
                'description' => 'Kegiatan mengaji menggunakan Metode Ummi, salah satu program unggulan sekolah.',
                'image_path' => 'ecms/programs/ummi-2.webp', 'sort_order' => 1,
                'body' => '<p>Metode Ummi tercantum dalam berkas program unggulan KB Aisyiyah 2 Dau. Kegiatan ini menjadi bagian dari pengenalan membaca Al-Qur’an bagi anak.</p><h2>Pendampingan belajar</h2><p>Guru mendampingi anak dalam kegiatan mengaji sesuai pelaksanaan di sekolah. Rincian jadwal dan tahapan belajar dapat dikonfirmasi langsung kepada pihak sekolah.</p>',
            ],
            [
                'slug' => 'tabungan-filantropis-lazismu', 'title' => 'Tabungan Filantropis LAZISMU',
                'description' => 'Program unggulan sekolah yang mengenalkan kegiatan filantropi bersama LAZISMU.',
                'image_path' => 'ecms/programs/lazismu-1.webp', 'sort_order' => 2,
                'body' => '<p>Tabungan Filantropis LAZISMU tercantum sebagai salah satu program unggulan KB Aisyiyah 2 Dau. Program ini mengenalkan nilai kepedulian dan berbagi kepada anak melalui kegiatan filantropi.</p><h2>Informasi program</h2><p>Dokumen yang tersedia belum menjelaskan mekanisme tabungan atau penyalurannya. Orang tua dapat menghubungi sekolah untuk memperoleh keterangan pelaksanaan terbaru.</p>',
            ],
            [
                'slug' => 'tabungan-sampah', 'title' => 'Program Tabungan Sampah',
                'description' => 'Program unggulan yang mengangkat tema kepedulian lingkungan melalui kegiatan tabungan sampah.',
                'image_path' => 'ecms/programs/tabungan-sampah-2.webp', 'sort_order' => 3,
                'body' => '<p>Program Tabungan Sampah tercantum dalam dokumentasi program unggulan sekolah. Kegiatan ini mengangkat kepedulian terhadap lingkungan sebagai bagian dari pengalaman belajar anak.</p><h2>Belajar peduli lingkungan</h2><p>Dokumentasi sekolah menunjukkan kegiatan yang berkaitan dengan tabungan sampah. Untuk mengetahui tata cara pengumpulan dan pengelolaan sampah, silakan menghubungi sekolah.</p>',
            ],
        ];

        foreach ($programs as $program) {
            $existing = Program::query()->where('slug', $program['slug'])->first();
            $program['image_path'] = $this->assetPathOrExisting($program['image_path'], $existing?->image_path);

            Program::query()->updateOrCreate(['slug' => $program['slug']], $program + ['status' => 'published']);
        }
    }

    private function seedExtracurriculars(): void
    {
        $activities = [
            ['title' => 'Renang', 'description' => 'Kegiatan ekstrakurikuler renang yang tercantum dalam dokumentasi sekolah.', 'image_path' => 'ecms/extracurriculars/renang.webp'],
            ['title' => 'Angklung', 'description' => 'Kegiatan ekstrakurikuler angklung yang mengenalkan anak pada musik dan alat musik tradisional.', 'image_path' => 'ecms/extracurriculars/angklung-1.webp'],
            ['title' => 'Hizbul Wathan', 'description' => 'Kegiatan ekstrakurikuler Hizbul Wathan yang tercantum dalam dokumentasi sekolah.', 'image_path' => 'ecms/extracurriculars/hisbul-wathan-1.webp'],
            ['title' => 'Tari', 'description' => 'Kegiatan ekstrakurikuler tari dengan dokumentasi kegiatan siswa dari berkas sekolah.', 'image_path' => 'ecms/extracurriculars/tari.webp'],
            ['title' => 'Mewarnai', 'description' => 'Kegiatan mewarnai untuk memberi ruang bagi anak berekspresi melalui warna.', 'image_path' => 'ecms/extracurriculars/mewarnai.webp'],
        ];

        foreach ($activities as $index => $attributes) {
            $existing = Extracurricular::query()->where('title', $attributes['title'])->first();
            $attributes['image_path'] = $this->assetPathOrExisting($attributes['image_path'], $existing?->image_path);

            Extracurricular::query()->updateOrCreate(
                ['title' => $attributes['title']],
                $attributes + ['sort_order' => $index + 1, 'status' => 'published']
            );
        }
    }

    private function seedTestimonials(): void
    {
        Testimonial::query()->where('name', 'like', 'Wali Murid Contoh%')->update(['status' => 'draft']);

        $testimonials = [
            [
                'name' => 'Zumrotul Azizah Chozin, M.Pd',
                'role' => 'Wali Murid',
                'photo_path' => 'ecms/testimonials/zumrotul-azizah-chozin.webp',
                'sort_order' => 1,
                'content' => 'Alhamdulillah, kami sangat bersyukur dan senang bisa menjadi bagian dari keluarga besar KB Alam Aisyiyah 2 Dau. Senang melihat anak berangkat sekolah dengan ceria dan pulang membawa cerita baru setiap harinya. Sekolah yang bukan hanya menjadi tempat anak belajar, tetapi juga tempat anak tumbuh, bermain, bereksplorasi, dan mengembangkan potensi dirinya dengan penuh keceriaan. Para guru sangat sabar, ramah, dan penuh kasih sayang dalam mendampingi anak-anak. Pembelajaran yang menyenangkan, lingkungan yang nyaman, serta penanaman nilai-nilai agama dan akhlak menjadi nilai lebih dari sekolah ini. Terima kasih KB Alam Aisyiyah 2 Dau telah menjadi tempat yang baik bagi anak-anak untuk belajar mandiri, percaya diri, bersosialisasi, dan mengenal banyak hal baru. Semoga KB Alam Aisyiyah 2 Dau semakin maju, semakin berkualitas, dan terus melahirkan generasi yang cerdas, ceria, mandiri, serta berakhlak mulia. Sukses selalu KB Alam Aisyiyah 2 Dau! Sekolah ramah anak, tempat tumbuh dan belajar dengan penuh cinta.',
            ],
            [
                'name' => 'Akhmad Ari Wibowo, M.Pd',
                'role' => 'Kepala MA Muhammadiyah 1 Kota Malang · Wali Murid Hanan Kanzur Rosyad Wibowo',
                'photo_path' => 'ecms/testimonials/akhmad-ari-wibowo.webp',
                'sort_order' => 2,
                'content' => 'KB Aisyiyah 2 Dau Malang adalah tempat yang tepat untuk tumbuh kembang anak sebelum masuk ke jenjang Sekolah Dasar. Sekolah ini memberi kesempatan kepada anak-anak untuk mengenal belajar sesuai dengan fitrah mereka yang masih senang bermain dengan mengedepankan kemampuan motorik halusnya. Anak-anak juga dibimbing secara seimbang dalam ilmu agama, ibadah, dan mengaji sesuai dengan kemampuannya masing-masing. Bangga pernah menjadi bagian dari sekolah ini.',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            $existing = Testimonial::query()->where('name', $testimonial['name'])->first();
            $testimonial['photo_path'] = $this->assetPathOrExisting($testimonial['photo_path'], $existing?->photo_path);

            Testimonial::query()->updateOrCreate(['name' => $testimonial['name']], $testimonial + ['status' => 'published']);
        }
    }

    private function seedGallery(): void
    {
        Photo::query()->where('caption', 'like', 'Ilustrasi dummy:%')->update(['status' => 'draft']);

        $categories = [
            'harian' => 'Kegiatan Harian',
            'perayaan' => 'Acara & Perayaan',
            'kreativitas' => 'Kreativitas',
            'outdoor' => 'Outdoor',
            'program-unggulan' => 'Program Unggulan',
            'ekstrakurikuler' => 'Ekstrakurikuler',
        ];

        $categoryRecords = [];
        foreach ($categories as $index => $name) {
            $categoryRecords[$index] = GalleryCategory::query()->updateOrCreate(
                ['slug' => $index],
                ['name' => $name, 'sort_order' => count($categoryRecords) + 1]
            );
        }

        $photos = [
            ['category' => 'harian', 'path' => 'ecms/gallery/dewan-guru.webp', 'caption' => 'Dewan Guru KB Aisyiyah 2 Dau', 'description' => '<p>Dokumentasi dewan guru KB Aisyiyah 2 Dau dari album sekolah.</p>'],
            ['category' => 'harian', 'path' => 'ecms/gallery/foto-bersama.webp', 'caption' => 'Kebersamaan Warga KB Aisyiyah 2 Dau', 'description' => '<p>Foto kebersamaan dari album dokumentasi KB Aisyiyah 2 Dau.</p>'],
            ['category' => 'harian', 'path' => 'ecms/gallery/pengurus-paguyuban.webp', 'caption' => 'Pengurus Paguyuban Tahun Ajaran 2025/2026', 'description' => '<p>Dokumentasi pengurus paguyuban KB Aisyiyah 2 Dau tahun ajaran 2025/2026.</p>'],
            ['category' => 'program-unggulan', 'program' => 'tabungan-filantropis-lazismu', 'path' => 'ecms/gallery/lazismu-1.webp', 'caption' => 'Tabungan Filantropis LAZISMU · Dokumentasi 1', 'description' => '<p>Dokumentasi program Tabungan Filantropis LAZISMU yang tercantum dalam berkas program unggulan sekolah.</p>'],
            ['category' => 'program-unggulan', 'program' => 'tabungan-filantropis-lazismu', 'path' => 'ecms/gallery/lazismu-2.webp', 'caption' => 'Tabungan Filantropis LAZISMU · Dokumentasi 2', 'description' => '<p>Foto kegiatan program Tabungan Filantropis LAZISMU. Rincian pelaksanaan dapat ditanyakan kepada pihak sekolah.</p>'],
            ['category' => 'program-unggulan', 'program' => 'tabungan-filantropis-lazismu', 'path' => 'ecms/gallery/lazismu-3.webp', 'caption' => 'Tabungan Filantropis LAZISMU · Dokumentasi 3', 'description' => '<p>Foto kegiatan program Tabungan Filantropis LAZISMU dari dokumentasi sekolah.</p>'],
            ['category' => 'program-unggulan', 'program' => 'metode-ummi', 'path' => 'ecms/gallery/ummi-1.webp', 'caption' => 'Mengaji Metode Ummi · Dokumentasi 1', 'description' => '<p>Dokumentasi kegiatan mengaji Metode Ummi, salah satu program unggulan KB Aisyiyah 2 Dau.</p>'],
            ['category' => 'program-unggulan', 'program' => 'metode-ummi', 'path' => 'ecms/gallery/ummi-2.webp', 'caption' => 'Mengaji Metode Ummi · Dokumentasi 2', 'description' => '<p>Foto kegiatan mengaji Metode Ummi dari berkas dokumentasi sekolah.</p>'],
            ['category' => 'program-unggulan', 'program' => 'tabungan-sampah', 'path' => 'ecms/gallery/sampah-1.webp', 'caption' => 'Program Tabungan Sampah · Dokumentasi 1', 'description' => '<p>Dokumentasi Program Tabungan Sampah yang tercantum dalam daftar program unggulan sekolah.</p>'],
            ['category' => 'program-unggulan', 'program' => 'tabungan-sampah', 'path' => 'ecms/gallery/sampah-2.webp', 'caption' => 'Program Tabungan Sampah · Dokumentasi 2', 'description' => '<p>Foto kegiatan Tabungan Sampah sebagai bagian dari dokumentasi program sekolah.</p>'],
            ['category' => 'ekstrakurikuler', 'path' => 'ecms/gallery/angklung-1.webp', 'caption' => 'Ekstrakurikuler Angklung · Dokumentasi 1', 'description' => '<p>Dokumentasi kegiatan ekstrakurikuler angklung di KB Aisyiyah 2 Dau.</p>'],
            ['category' => 'ekstrakurikuler', 'path' => 'ecms/gallery/angklung-2.webp', 'caption' => 'Ekstrakurikuler Angklung · Dokumentasi 2', 'description' => '<p>Foto kegiatan angklung dari dokumentasi sekolah.</p>'],
            ['category' => 'ekstrakurikuler', 'path' => 'ecms/gallery/hizbul-wathan-1.webp', 'caption' => 'Ekstrakurikuler Hizbul Wathan · Dokumentasi 1', 'description' => '<p>Dokumentasi kegiatan ekstrakurikuler Hizbul Wathan.</p>'],
            ['category' => 'ekstrakurikuler', 'path' => 'ecms/gallery/hizbul-wathan-2.webp', 'caption' => 'Ekstrakurikuler Hizbul Wathan · Dokumentasi 2', 'description' => '<p>Foto kegiatan Hizbul Wathan dari berkas sekolah.</p>'],
            ['category' => 'ekstrakurikuler', 'path' => 'ecms/gallery/tari.webp', 'caption' => 'Ekstrakurikuler Tari', 'description' => '<p>Dokumentasi kegiatan ekstrakurikuler tari.</p>'],
            ['category' => 'ekstrakurikuler', 'path' => 'ecms/gallery/renang.webp', 'caption' => 'Ekstrakurikuler Renang', 'description' => '<p>Dokumentasi kegiatan ekstrakurikuler renang.</p>'],
            ['category' => 'ekstrakurikuler', 'path' => 'ecms/gallery/mewarnai.webp', 'caption' => 'Kegiatan Mewarnai', 'description' => '<p>Dokumentasi kegiatan mewarnai dari berkas sekolah.</p>'],
        ];

        foreach ($photos as $index => $attributes) {
            $photo = Photo::withTrashed()->firstOrNew(['caption' => $attributes['caption']]);
            $imagePath = $this->assetPathOrExisting($attributes['path'], $photo->image_path);

            if (! $imagePath) {
                continue;
            }

            $photo->fill([
                'gallery_category_id' => $categoryRecords[$attributes['category']]->id,
                'program_id' => isset($attributes['program'])
                    ? Program::query()->where('slug', $attributes['program'])->value('id')
                    : null,
                'image_path' => $imagePath,
                'description' => $attributes['description'],
                'sort_order' => $index + 1,
                'status' => 'published',
                'is_home_activity' => $attributes['caption'] === 'Ekstrakurikuler Renang',
            ]);
            $photo->deleted_at = null;
            $photo->save();
        }
    }

    private function assetPathOrExisting(string $candidate, ?string $existing): ?string
    {
        return Storage::disk('public')->exists($candidate) ? $candidate : $existing;
    }
}
