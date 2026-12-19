<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\DaycareStep;
use App\Models\DevelopmentAspect;
use App\Models\EducationHistory;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Feature;
use App\Models\GalleryCategory;
use App\Models\MissionPoint;
use App\Models\OrganizationMember;
use App\Models\Photo;
use App\Models\Program;
use App\Models\SectionContent;
use App\Models\SiteSetting;
use App\Models\StaffMember;
use App\Models\StaffTraining;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class EcmsSeeder extends Seeder
{
    public function run(): void
    {
        
        Schema::withoutForeignKeyConstraints(function () {
            $this->seedAdmin();
            $this->seedSiteSettings();
            $this->seedHomeContent();
            $this->seedAboutContent();
            $this->seedStrukturOrganisasiContent();
            $this->seedSdmContent();
            $this->seedProgramContent();
            $this->seedDaycareContent();
            $this->seedGalleryContent();
            $this->seedArtikelContent();
            $this->seedContactContent();
        });
    }

    private function seedAdmin(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@dau.com'],
            [
                'name' => 'Admin KB Aisyiyah 2 Dau',
                'password' => bcrypt('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }

    private function seedSiteSettings(): void
    {
        SiteSetting::query()->updateOrCreate([], [
            'site_name' => "KB 'Aisyiyah 2 Dau",
            'tagline' => 'Kelompok Bermain',
            'address' => 'Kecamatan Dau, Kabupaten Malang, Jawa Timur',
            // Isi nomor resmi Bu Luluk melalui Admin → Kelola Contact.
            'phone' => null,
            'phone_name' => 'Bu Luluk',
            'phone_secondary' => null,
            'phone_secondary_name' => null,
            // Isi email resmi melalui Admin → Kelola Contact.
            'email' => null,
            'instagram_handle' => '@kb_aisyiyah2.dau',
            'instagram_url' => 'https://www.instagram.com/kb_aisyiyah2.dau/',
            'maps_embed_url' => 'https://www.google.com/maps?q=KB%20Aisyiyah%202%20Dau%20Malang&output=embed',
            'operational_hours' => 'Senin – Jumat, 08.00 – 15.00 WIB',
        ]);
    }

    /**
     * @param  array<string, string>  $values
     */
    private function putSection(string $section, array $values): void
    {
        foreach ($values as $key => [$value, $type]) {
            SectionContent::query()->updateOrCreate(
                ['section' => $section, 'key' => $key],
                ['value' => $value, 'type' => $type]
            );
        }
    }

    private function seedHomeContent(): void
    {
        $this->putSection('home', [
            'hero_eyebrow' => ['Pendidikan Anak Usia Dini · Dau, Kabupaten Malang', 'text'],
            'hero_title' => ['Menumbuhkan Iman, Karakter, dan Kegembiraan Belajar Sejak Usia Dini', 'text'],
            'hero_subtitle' => ["KB 'Aisyiyah 2 Dau adalah Kelompok Bermain di bawah naungan Pimpinan Cabang 'Aisyiyah Dau, Kabupaten Malang. Kami mendampingi anak usia 2–6 tahun tumbuh melalui bermain, kebiasaan islami, dan pembelajaran yang hangat bersama keluarga.", 'richtext'],
            'hero_button1_label' => ['Hubungi Kami', 'text'],
            'hero_button2_label' => ['Tentang Kami', 'text'],
            'hero_image' => [null, 'image'],
            'stat_usia_value' => ['2–6 Tahun', 'text'],
            'stat_naungan_value' => ["'Aisyiyah", 'text'],
            'stat_lokasi_value' => ['Dau, Malang', 'text'],
            'video_eyebrow' => ['Video Profil', 'text'],
            'video_title' => ["Mengenal KB 'Aisyiyah 2 Dau Lebih Dekat", 'text'],
            'profile_video' => [null, 'video'],
            'keunggulan_eyebrow' => ["Mengapa KB 'Aisyiyah 2 Dau", 'text'],
            'keunggulan_title' => ['Pendampingan Tumbuh Kembang yang Islami dan Menyeluruh', 'text'],
            'about_teaser_eyebrow' => ['Tentang Kami', 'text'],
            'about_teaser_title' => ["Bagian dari Gerakan 'Aisyiyah untuk Pendidikan Anak Usia Dini", 'text'],
            'about_teaser_body' => ["KB 'Aisyiyah 2 Dau adalah lembaga PAUD jalur Kelompok Bermain di bawah naungan Pimpinan Cabang 'Aisyiyah Dau, Kabupaten Malang — organisasi otonom perempuan Muhammadiyah yang telah bergerak di bidang pendidikan sejak 1917.", 'richtext'],
            'about_teaser_visi' => ['Terwujudnya generasi usia dini yang beriman, berakhlak mulia, cerdas, dan mandiri.', 'text'],
            'gallery_teaser_eyebrow' => ['Galeri Kegiatan', 'text'],
            'gallery_teaser_title' => ['Momen Belajar dan Bermain Sehari-hari', 'text'],
            'testimoni_eyebrow' => ['Testimoni', 'text'],
            'testimoni_title' => ['Apa Kata Orang Tua tentang Kami', 'text'],
            'contact_cta_eyebrow' => ['Hubungi Kami', 'text'],
            'contact_cta_title' => ['Tertarik Mendaftarkan Putra-Putri Anda?', 'text'],
            'contact_cta_body' => ['Silakan hubungi kami untuk informasi pendaftaran, kunjungan, atau konsultasi lebih lanjut.', 'text'],
        ]);

        Feature::query()->truncate();
        $features = [
            ['icon' => 'book', 'title' => 'Kurikulum Islami Terpadu', 'description' => 'Pembiasaan akhlak dan nilai keislaman dipadukan dengan capaian perkembangan anak usia dini.'],
            ['icon' => 'people', 'title' => 'Pendidik yang Peduli', 'description' => 'Guru memahami tahap tumbuh kembang anak usia 2–6 tahun dan mendampingi dengan sabar.'],
            ['icon' => 'play', 'title' => 'Belajar Melalui Bermain', 'description' => 'Kegiatan edukatif menstimulasi motorik, bahasa, kognitif, dan sosial-emosional anak.'],
            ['icon' => 'shield', 'title' => 'Lingkungan Terpercaya', 'description' => "Berada di bawah naungan Pimpinan Cabang 'Aisyiyah Dau dengan pengawasan penuh setiap kegiatan."],
        ];
        foreach ($features as $i => $feature) {
            Feature::query()->create($feature + ['sort_order' => $i + 1, 'status' => 'published']);
        }

        Testimonial::query()->truncate();
        $testimonials = [
            ['name' => 'Wali Murid Contoh 1', 'role' => 'Orang Tua (Data Dummy)', 'content' => 'Anak saya jadi lebih berani bercerita dan senang berangkat sekolah. Guru juga rutin berbagi kabar tentang kegiatan di kelas.'],
            ['name' => 'Wali Murid Contoh 2', 'role' => 'Orang Tua (Data Dummy)', 'content' => 'Kegiatan bermainnya terasa menyenangkan sekaligus membantu anak belajar mandiri, berbagi, dan mengikuti rutinitas harian.'],
            ['name' => 'Wali Murid Contoh 3', 'role' => 'Orang Tua (Data Dummy)', 'content' => 'Lingkungan sekolah terasa hangat. Anak mendapat kesempatan mencoba banyak kegiatan sesuai tahap tumbuh kembangnya.'],
            ['name' => 'Wali Murid Contoh 4', 'role' => 'Orang Tua (Data Dummy)', 'content' => 'Kami senang karena anak belajar berinteraksi dengan teman dan mulai terbiasa melakukan hal sederhana secara mandiri.'],
        ];
        foreach ($testimonials as $i => $testimonial) {
            Testimonial::query()->create($testimonial + [
                'photo_path' => null,
                'sort_order' => $i + 1,
                'status' => 'published',
            ]);
        }
    }

    private function seedAboutContent(): void
    {
        $this->putSection('about', [
            'page_title' => ["Tentang KB 'Aisyiyah 2 Dau", 'text'],
            'sejarah_eyebrow' => ['Sejarah & Naungan', 'text'],
            'sejarah_title' => ["Bagian dari Gerakan 'Aisyiyah untuk Pendidikan Anak Usia Dini", 'text'],
            'sejarah_paragraf_1' => ["KB 'Aisyiyah 2 Dau adalah lembaga Pendidikan Anak Usia Dini (PAUD) jalur Kelompok Bermain yang berada di bawah naungan Pimpinan Cabang 'Aisyiyah Dau, Kabupaten Malang — organisasi otonom perempuan Muhammadiyah yang telah bergerak di bidang pendidikan, kesehatan, dan kesejahteraan sosial sejak tahun 1917.", 'richtext'],
            'sejarah_paragraf_2' => ['Meneruskan amanah tersebut, kami hadir untuk memberikan layanan pendidikan usia dini yang islami, hangat, dan terjangkau bagi keluarga di wilayah Kecamatan Dau dan sekitarnya, guna menumbuhkan generasi yang berakhlak mulia, cerdas, dan mandiri sejak dini.', 'richtext'],
            'sejarah_paragraf_3' => ["Sebagai bagian dari amal usaha 'Aisyiyah, seluruh kegiatan belajar-mengajar berada dalam pengawasan dan pembinaan Pimpinan Cabang 'Aisyiyah Dau, sejalan dengan semangat gerakan 'Aisyiyah dalam mencerdaskan dan memberdayakan masyarakat melalui pendidikan.", 'richtext'],
            'visi' => ['Terwujudnya generasi usia dini yang beriman, berakhlak mulia, cerdas, dan mandiri.', 'text'],
            'perkembangan_eyebrow' => ['Program Pembelajaran', 'text'],
            'perkembangan_title' => ['Aspek Perkembangan yang Kami Dampingi', 'text'],
            'fasilitas_eyebrow' => ['Fasilitas', 'text'],
            'fasilitas_title' => ['Lingkungan Belajar yang Ramah Anak', 'text'],
            'ekskul_eyebrow' => ['Ekstrakurikuler', 'text'],
            'ekskul_title' => ['Kegiatan Tambahan untuk Mengembangkan Minat Anak', 'text'],
            'cta_title' => ['Ingin Tahu Lebih Banyak?', 'text'],
            'cta_body' => ['Kunjungi kami langsung atau hubungi melalui kontak resmi untuk konsultasi pendaftaran.', 'text'],
        ]);

        MissionPoint::query()->truncate();
        $missions = [
            'Menanamkan nilai-nilai keislaman sejak usia dini melalui pembiasaan sehari-hari.',
            'Menyelenggarakan pembelajaran yang menyenangkan sesuai tahap tumbuh kembang anak.',
            'Membangun kerja sama yang erat antara pendidik, orang tua, dan lingkungan sekitar.',
            'Menyiapkan anak secara mental dan sosial untuk melanjutkan ke jenjang TK/RA.',
        ];
        foreach ($missions as $i => $content) {
            MissionPoint::query()->create(['content' => $content, 'sort_order' => $i + 1, 'status' => 'published']);
        }

        DevelopmentAspect::query()->truncate();
        $aspects = [
            ['title' => 'Nilai Agama & Moral', 'description' => 'Pembiasaan doa harian, akhlak, dan adab sesuai tuntunan islami.'],
            ['title' => 'Fisik Motorik', 'description' => 'Motorik kasar dan halus melalui permainan aktif dan terarah.'],
            ['title' => 'Kognitif', 'description' => 'Mengenal bentuk, warna, angka, dan hubungan sebab-akibat sederhana.'],
            ['title' => 'Bahasa', 'description' => 'Memperkaya kosakata, kemampuan mendengarkan, dan bercerita sederhana.'],
            ['title' => 'Sosial Emosional', 'description' => 'Berbagi, sabar menunggu giliran, dan membangun rasa percaya diri.'],
            ['title' => 'Seni', 'description' => 'Mewarnai, musik, dan gerak sebagai media ekspresi diri anak.'],
        ];
        foreach ($aspects as $i => $aspect) {
            DevelopmentAspect::query()->create($aspect + ['sort_order' => $i + 1, 'status' => 'published']);
        }

        Facility::query()->truncate();
        $facilities = [
            ['title' => 'Ruang Bermain Indoor', 'description' => 'Ruang kelas nyaman dengan alat permainan edukatif (APE).', 'detail' => 'Ruang kelas yang bersih, terang, dan aman untuk anak. Dilengkapi alat permainan edukatif (APE) yang menstimulasi motorik, bahasa, dan kognitif sesuai usia.'],
            ['title' => 'Area Bermain Outdoor', 'description' => 'Ruang terbuka untuk kegiatan motorik kasar dan bermain bersama.', 'detail' => 'Halaman terbuka untuk bermain ayunan, perosotan, dan kegiatan motorik kasar di bawah pengawasan guru.'],
            ['title' => 'Ruang Mengaji', 'description' => 'Tempat kegiatan pembiasaan mengaji dan doa harian.', 'detail' => 'Tempat anak membiasakan doa harian, hafalan surat pendek, dan belajar mengenal huruf hijaiyah dengan metode yang menyenangkan.'],
            ['title' => 'Alat Permainan Edukatif', 'description' => 'Media belajar yang mendukung stimulasi tumbuh kembang anak.', 'detail' => 'Koleksi balok, puzzle, dan media sensori untuk melatih konsentrasi, kreativitas, dan koordinasi tangan-mata.'],
            ['title' => 'Mushola', 'description' => 'Tempat anak berlatih wudhu dan shalat bersama.', 'detail' => 'Anak dikenalkan tata cara wudhu dan gerakan shalat secara bertahap dan menyenangkan.'],
            ['title' => 'Toilet Ramah Anak', 'description' => 'Toilet bersih dengan ukuran sesuai anak usia dini.', 'detail' => 'Toilet dengan ukuran dan perlengkapan sesuai anak untuk melatih kemandirian (toilet training) dengan aman.'],
            ['title' => 'Pojok Baca', 'description' => 'Sudut buku cerita bergambar untuk menumbuhkan minat baca.', 'detail' => 'Buku cerita bergambar dan kisah islami yang dibacakan guru secara rutin untuk menumbuhkan minat baca sejak dini.'],
            ['title' => 'Ruang Makan & Cuci Tangan', 'description' => 'Area makan bersama dan pembiasaan hidup bersih.', 'detail' => 'Anak dibiasakan mencuci tangan, berdoa sebelum makan, dan makan bersama dengan tertib.'],
        ];
        foreach ($facilities as $i => $facility) {
            Facility::query()->create($facility + ['sort_order' => $i + 1, 'status' => 'published']);
        }

        Extracurricular::query()->truncate();
        $extracurriculars = [
            ['title' => 'Renang', 'description' => 'Pengenalan air dan dasar renang yang aman, menyenangkan, dan didampingi guru.'],
            ['title' => 'Angklung', 'description' => 'Mengenal alat musik tradisional dan melatih kekompakan serta pendengaran lewat bermain angklung.'],
            ['title' => 'Hisbul Wathan', 'description' => 'Kegiatan kepanduan khas Muhammadiyah untuk menumbuhkan disiplin, kemandirian, dan cinta tanah air.'],
        ];
        foreach ($extracurriculars as $i => $row) {
            Extracurricular::query()->create($row + ['sort_order' => $i + 1, 'status' => 'published']);
        }
    }

    private function seedStrukturOrganisasiContent(): void
    {
        $this->putSection('struktur_organisasi', [
            'page_title' => ['Struktur Organisasi', 'text'],
            'intro_text' => ["Struktur kepengurusan KB 'Aisyiyah 2 Dau di bawah pembinaan Pimpinan Cabang 'Aisyiyah Dau, Kabupaten Malang.", 'richtext'],
            'struktur_image' => [null, 'image'],
            'image_caption' => ['Bagan struktur organisasi — lengkapi dengan dokumen resmi sebelum situs dipublikasikan.', 'text'],
            'members_title' => ['Susunan Pengurus', 'text'],
        ]);

        OrganizationMember::query()->truncate();
        $members = [
            ['position' => 'Pembina', 'name' => "Pimpinan Cabang 'Aisyiyah Dau (Contoh)"],
            ['position' => 'Ketua Pengelola', 'name' => 'Ibu Siti Rahma (Data Contoh)'],
            ['position' => 'Kepala KB', 'name' => 'Ibu Nur Aisyah (Data Contoh)'],
            ['position' => 'Sekretaris', 'name' => 'Ibu Rina Fitriyani (Data Contoh)'],
            ['position' => 'Bendahara', 'name' => 'Ibu Dewi Lestari (Data Contoh)'],
            ['position' => 'Pendidik', 'name' => 'Ibu Maya Safitri (Data Contoh)'],
        ];
        foreach ($members as $i => $member) {
            OrganizationMember::query()->create($member + ['sort_order' => $i + 1, 'status' => 'published']);
        }
    }

    private function seedSdmContent(): void
    {
        $this->putSection('sdm', [
            'page_title' => ['Guru', 'text'],
            'intro_text' => ['Tenaga pendidik kami telah mengikuti pelatihan PAUD dan memahami tahap tumbuh kembang anak usia 2–6 tahun.', 'richtext'],
        ]);

        EducationHistory::query()->truncate();
        StaffTraining::query()->truncate();
        StaffMember::query()->truncate();
        $staff = [
            [
                'name' => 'Ibu Nur Aisyah (Data Contoh)', 'role' => 'Kepala KB',
                'joined_year' => '2018',
                'bio' => 'Contoh profil: mendampingi kegiatan belajar anak usia dini dan berkomunikasi dengan keluarga mengenai proses tumbuh kembang anak.',
                'education' => [['degree' => 'S1 Pendidikan Guru PAUD (Contoh)', 'institution' => 'Universitas Contoh Malang', 'year' => '2015']],
                'trainings' => [
                    ['name' => 'Pelatihan Stimulasi Tumbuh Kembang Anak Usia Dini (Contoh)', 'year' => '2022'],
                    ['name' => 'Workshop Pembelajaran Berbasis Bermain (Contoh)', 'year' => '2024'],
                ],
            ],
            [
                'name' => 'Ibu Rina Fitriyani (Data Contoh)', 'role' => 'Pendidik Kelompok A',
                'joined_year' => '2020',
                'bio' => 'Contoh profil: menyukai kegiatan bercerita, seni, dan permainan yang mendorong anak berani mencoba hal baru.',
                'education' => [['degree' => 'S1 Pendidikan Anak Usia Dini (Contoh)', 'institution' => 'Institut Pendidikan Contoh', 'year' => '2018']],
                'trainings' => [
                    ['name' => 'Pelatihan Pengelolaan Kelas Ramah Anak (Contoh)', 'year' => '2023'],
                ],
            ],
            [
                'name' => 'Ibu Maya Safitri (Data Contoh)', 'role' => 'Pendidik Kelompok B',
                'joined_year' => '2021',
                'bio' => 'Contoh profil: mendampingi anak berlatih mandiri, bekerja sama, dan mengenali emosi melalui kegiatan kelompok.',
                'education' => [['degree' => 'S1 Psikologi Pendidikan (Contoh)', 'institution' => 'Sekolah Tinggi Contoh', 'year' => '2019']],
                'trainings' => [
                    ['name' => 'Seminar Komunikasi Positif dengan Anak (Contoh)', 'year' => '2024'],
                    ['name' => 'Pelatihan Pertolongan Pertama untuk Anak (Contoh)', 'year' => '2025'],
                ],
            ],
        ];
        foreach ($staff as $i => $member) {
            $created = StaffMember::query()->create([
                'name' => $member['name'],
                'role' => $member['role'],
                'bio' => $member['bio'],
                'joined_year' => $member['joined_year'],
                'photo_path' => null,
                'sort_order' => $i + 1,
                'status' => 'published',
            ]);

            foreach ($member['education'] as $education) {
                $created->educationHistories()->create($education);
            }

            foreach ($member['trainings'] as $training) {
                $created->trainings()->create($training);
            }
        }
    }

    private function seedProgramContent(): void
    {
        $this->putSection('program', [
            'page_title' => ['Program & Keunggulan KB', 'text'],
            'intro_text' => ["Kenali program pendampingan tumbuh kembang di KB 'Aisyiyah 2 Dau agar orang tua lebih memahami apa yang anak dapatkan setiap hari.", 'richtext'],
            'advantage_title' => ['Mengapa Memilih KB Kami', 'text'],
            'advantage_body' => ['Pembelajaran melalui bermain, pembiasaan islami, guru yang terlatih, dan komunikasi yang terbuka dengan orang tua dalam memantau perkembangan anak.', 'richtext'],
        ]);

        Program::query()->truncate();
        $programs = [
            [
                'title' => 'Pembiasaan Islami',
                'description' => 'Doa harian, adab, dan kegiatan keislaman dikenalkan dengan cara sederhana dan menyenangkan.',
                'body' => '<p><strong>Data contoh untuk pratinjau lokal.</strong> Pembiasaan Islami membantu anak mengenal nilai kebaikan melalui rutinitas sehari-hari yang dekat dengan pengalaman mereka.</p><h2>Kegiatan yang dikenalkan</h2><ul><li>Mengucapkan salam dan berdoa sebelum memulai kegiatan.</li><li>Mengenal doa harian, surat pendek, dan kalimat thayyibah sesuai tahap usia.</li><li>Berlatih adab makan, berbagi, dan menjaga kebersihan.</li></ul><h2>Manfaat bagi anak</h2><p>Anak mendapat kesempatan belajar melalui teladan, pengulangan, cerita, lagu, dan permainan. Guru mendampingi dengan bahasa yang hangat tanpa membebani anak dengan hafalan yang terlalu banyak.</p><p>Kegiatan disesuaikan dengan usia dan kesiapan setiap anak. Orang tua dapat meneruskan pembiasaan serupa di rumah agar pengalaman anak terasa konsisten.</p>',
            ],
            [
                'title' => 'Bermain Sambil Belajar',
                'description' => 'Permainan terarah menjadi cara anak mencoba, bertanya, berkomunikasi, dan memahami lingkungan.',
                'body' => '<p><strong>Data contoh untuk pratinjau lokal.</strong> Bermain memberi ruang bagi anak untuk belajar sesuai rasa ingin tahu dan tahap perkembangannya. Guru menyiapkan kegiatan yang aman, menarik, dan memberi kesempatan anak bereksplorasi.</p><h2>Contoh kegiatan</h2><ul><li>Permainan balok untuk mengenal bentuk, ukuran, dan keseimbangan.</li><li>Bermain peran untuk melatih bahasa serta interaksi sosial.</li><li>Mengamati benda di sekitar dan menceritakan apa yang ditemukan.</li></ul><h2>Pendampingan guru</h2><p>Guru mengamati minat anak, memberi pertanyaan pemantik, dan membantu ketika dibutuhkan. Anak didorong mencoba sendiri dan belajar dari proses, bukan hanya mengejar hasil akhir.</p><p>Melalui kegiatan bermain bersama, anak juga berlatih menunggu giliran, berbagi alat, dan menyampaikan pendapat dengan percaya diri.</p>',
            ],
            [
                'title' => 'Motorik Kasar & Halus',
                'description' => 'Kegiatan gerak dan karya tangan membantu anak mengembangkan kekuatan, koordinasi, dan kemandirian.',
                'body' => '<p><strong>Data contoh untuk pratinjau lokal.</strong> Keterampilan motorik berkembang ketika anak mendapat kesempatan bergerak dan menggunakan benda dengan beragam cara. Kegiatan disusun bertahap agar anak merasa aman dan tetap menikmati prosesnya.</p><h2>Motorik kasar</h2><p>Anak diajak berjalan mengikuti jalur, melompat, menari, dan bermain bola di area yang diawasi guru. Kegiatan ini melatih keseimbangan, koordinasi tubuh, dan keberanian bergerak.</p><h2>Motorik halus</h2><p>Menggambar, meronce, menyusun balok kecil, meremas adonan, dan menempel menjadi contoh aktivitas untuk melatih jari serta koordinasi mata dan tangan.</p><p>Setiap anak berkembang dengan kecepatan yang berbeda. Guru memberi pilihan tingkat kesulitan dan apresiasi atas usaha anak.</p>',
            ],
            [
                'title' => 'Sosial Emosional',
                'description' => 'Anak berlatih mengenali perasaan, berkomunikasi, berbagi, dan membangun hubungan yang positif.',
                'body' => '<p><strong>Data contoh untuk pratinjau lokal.</strong> Pengalaman bersama teman membantu anak mengenal perasaan diri sendiri dan orang lain. Guru mencontohkan komunikasi yang baik dan menemani anak ketika menghadapi situasi baru.</p><h2>Pengalaman sehari-hari</h2><ul><li>Bermain kelompok dan bergiliran menggunakan alat permainan.</li><li>Menyebutkan perasaan melalui cerita, gambar, atau percakapan.</li><li>Berlatih meminta bantuan, menyampaikan kebutuhan, dan menyelesaikan masalah sederhana.</li></ul><h2>Kerja sama dengan keluarga</h2><p>Informasi dari orang tua membantu guru memahami kebiasaan dan kebutuhan anak. Komunikasi dua arah juga membuat dukungan bagi anak lebih selaras antara rumah dan sekolah.</p>',
            ],
        ];
        foreach ($programs as $i => $row) {
            Program::query()->create($row + ['image_path' => null, 'sort_order' => $i + 1, 'status' => 'published']);
        }
    }

    private function seedDaycareContent(): void
    {
        $this->putSection('daycare', [
            'page_title' => ['Daycare', 'text'],
            'intro_text' => ["Layanan penitipan anak (daycare) KB 'Aisyiyah 2 Dau untuk orang tua yang bekerja, dengan pengasuhan yang aman dan islami.", 'richtext'],
            'about_title' => ['Tentang Layanan Daycare', 'text'],
            'about_body' => ['Daycare kami melayani anak usia 2–6 tahun dengan pengawasan guru terlatih, jadwal makan dan istirahat teratur, serta kegiatan bermain edukatif sepanjang hari.', 'richtext'],
            'registration_title' => ['Pendaftaran Daycare', 'text'],
            'registration_body' => ['Ikuti langkah berikut untuk mendaftarkan putra-putri Anda. Biaya dan ketersediaan tempat dapat ditanyakan langsung kepada kami.', 'richtext'],
        ]);

        DaycareStep::query()->truncate();
        $steps = [
            ['title' => 'Hubungi Kami', 'description' => 'Tanyakan ketersediaan tempat dan informasi biaya melalui nomor kontak atau email resmi.'],
            ['title' => 'Kunjungi Sekolah', 'description' => 'Lihat langsung lingkungan dan fasilitas, serta berdiskusi dengan guru.'],
            ['title' => 'Lengkapi Berkas', 'description' => 'Siapkan fotokopi akta kelahiran, kartu keluarga, dan pas foto anak.'],
            ['title' => 'Mulai Masa Adaptasi', 'description' => 'Anak mengikuti masa adaptasi bertahap hingga nyaman di lingkungan baru.'],
        ];
        foreach ($steps as $i => $row) {
            DaycareStep::query()->create($row + ['sort_order' => $i + 1, 'status' => 'published']);
        }
    }

    private function seedGalleryContent(): void
    {
        $this->putSection('gallery', [
            'page_title' => ['Gallery', 'text'],
            'intro_text' => ['Dokumentasi lengkap kegiatan dapat dilihat di akun Instagram resmi kami.', 'text'],
        ]);

        Photo::query()->truncate();
        GalleryCategory::query()->truncate();
        $categories = [
            'harian' => 'Kegiatan Harian',
            'perayaan' => 'Acara & Perayaan',
            'kreativitas' => 'Kreativitas',
            'outdoor' => 'Outdoor',
        ];
        $i = 1;
        $categoryRecords = [];
        foreach ($categories as $slug => $name) {
            $categoryRecords[$slug] = GalleryCategory::query()->create([
                'name' => $name,
                'slug' => $slug,
                'sort_order' => $i++,
            ]);
        }

        $samplePhotos = [
            ['category' => 'harian', 'path' => 'ecms/demo-gallery/kegiatan-harian.svg', 'caption' => 'Ilustrasi dummy: kegiatan belajar di kelas', 'description' => '<p><strong>Data dummy untuk pratinjau lokal.</strong> Anak-anak memulai kegiatan dengan berkumpul, menyapa teman, lalu mengikuti aktivitas bermain dan belajar yang telah disiapkan guru.</p><h2>Belajar melalui kegiatan harian</h2><p>Dalam contoh kegiatan ini, anak mengenal buku cerita, menyusun balok, dan berbagi alat permainan. Guru memberi pendampingan agar anak dapat mencoba, bertanya, dan bekerja sama dengan teman.</p>', 'is_home_activity' => true],
            ['category' => 'perayaan', 'path' => 'ecms/demo-gallery/acara-perayaan.svg', 'caption' => 'Ilustrasi dummy: acara dan perayaan sekolah', 'description' => '<p><strong>Data dummy untuk pratinjau lokal.</strong> Acara sekolah menjadi kesempatan bagi anak untuk berkegiatan bersama teman dan keluarga dalam suasana yang menyenangkan.</p><h2>Kebersamaan dalam kegiatan</h2><p>Ilustrasi ini mewakili dekorasi dan suasana perayaan. Isi acara sesungguhnya dapat berupa penampilan sederhana, permainan kelompok, atau kegiatan berbagi sesuai agenda sekolah.</p>'],
            ['category' => 'kreativitas', 'path' => 'ecms/demo-gallery/kreativitas.svg', 'caption' => 'Ilustrasi dummy: kegiatan seni dan kreativitas', 'description' => '<p><strong>Data dummy untuk pratinjau lokal.</strong> Anak bereksplorasi dengan warna dan bentuk melalui kegiatan menggambar atau membuat karya sederhana.</p><h2>Ruang untuk berekspresi</h2><p>Guru menyediakan bahan yang aman dan memberi anak kebebasan memilih warna. Proses mencoba, memegang alat, dan menceritakan karya menjadi bagian penting dari kegiatan.</p>'],
            ['category' => 'outdoor', 'path' => 'ecms/demo-gallery/kegiatan-outdoor.svg', 'caption' => 'Ilustrasi dummy: kegiatan bermain di luar ruang', 'description' => '<p><strong>Data dummy untuk pratinjau lokal.</strong> Bermain di luar ruang memberi anak kesempatan untuk bergerak aktif dan mengenal lingkungan sekitarnya.</p><h2>Gerak dan eksplorasi</h2><p>Anak dapat mengikuti permainan bola, berjalan melewati jalur sederhana, atau mengamati tanaman bersama guru. Kegiatan dilakukan dengan pengawasan dan disesuaikan dengan kondisi anak.</p>'],
        ];

        foreach ($samplePhotos as $index => $photo) {
            $categoryRecords[$photo['category']]->photos()->create([
                'image_path' => $photo['path'],
                'caption' => $photo['caption'],
                'description' => $photo['description'],
                'sort_order' => $index + 1,
                'status' => 'published',
                'is_home_activity' => $photo['is_home_activity'],
            ]);
        }
    }

    private function seedArtikelContent(): void
    {
        $this->putSection('artikel', [
            'page_title' => ['Artikel', 'text'],
            'intro_text' => ["Kabar dan dokumentasi kegiatan terbaru dari KB 'Aisyiyah 2 Dau.", 'text'],
        ]);

        Article::query()->truncate();
        $articles = [
            [
                'title' => 'Kegiatan Belajar Sambil Bermain di Bulan Ini',
                'slug' => 'kegiatan-belajar-sambil-bermain-bulan-ini',
                'excerpt' => 'Dokumentasi singkat kegiatan belajar sambil bermain anak-anak KB \'Aisyiyah 2 Dau sepanjang bulan ini. (Contoh berita — lengkapi dengan dokumentasi asli.)',
                'body' => "<p>Sepanjang bulan ini, anak-anak KB 'Aisyiyah 2 Dau mengikuti berbagai kegiatan belajar sambil bermain yang dirancang untuk menstimulasi motorik, bahasa, dan sosial-emosional mereka.</p><p>(Contoh isi artikel — silakan lengkapi dengan berita dan dokumentasi kegiatan yang sebenarnya melalui panel admin.)</p>",
                'published_at' => now()->subDays(3)->toDateString(),
                'is_highlight' => true,
            ],
            [
                'title' => 'Perayaan Hari Besar Islam Bersama Wali Murid',
                'slug' => 'perayaan-hari-besar-islam-bersama-wali-murid',
                'excerpt' => 'Perayaan hari besar Islam tahun ini diikuti dengan antusias oleh anak-anak dan wali murid. (Contoh berita — lengkapi dengan dokumentasi asli.)',
                'body' => "<p>Perayaan hari besar Islam menjadi salah satu momen istimewa bagi anak-anak KB 'Aisyiyah 2 Dau untuk mengenal dan mempraktikkan nilai-nilai keislaman bersama keluarga.</p><p>(Contoh isi artikel — silakan lengkapi dengan berita dan dokumentasi kegiatan yang sebenarnya melalui panel admin.)</p>",
                'published_at' => now()->subDays(10)->toDateString(),
                'is_highlight' => false,
            ],
            [
                'title' => "Kunjungan dan Silaturahmi Pimpinan Cabang 'Aisyiyah Dau",
                'slug' => 'kunjungan-silaturahmi-pimpinan-cabang-aisyiyah-dau',
                'excerpt' => "Pimpinan Cabang 'Aisyiyah Dau berkunjung untuk bersilaturahmi dan meninjau kegiatan belajar-mengajar. (Contoh berita — lengkapi dengan dokumentasi asli.)",
                'body' => "<p>Kunjungan ini merupakan bagian dari pembinaan rutin Pimpinan Cabang 'Aisyiyah Dau terhadap amal usaha di bidang pendidikan anak usia dini.</p><p>(Contoh isi artikel — silakan lengkapi dengan berita dan dokumentasi kegiatan yang sebenarnya melalui panel admin.)</p>",
                'published_at' => now()->subDays(20)->toDateString(),
                'is_highlight' => false,
            ],
        ];
        foreach ($articles as $article) {
            Article::query()->create($article + ['cover_image' => null, 'status' => 'published']);
        }
    }

    private function seedContactContent(): void
    {
        $this->putSection('contact', [
            'intro_text' => ['Untuk pertanyaan singkat, hubungi kami melalui nomor telepon. Untuk pertanyaan yang panjang atau rinci, silakan gunakan email resmi.', 'text'],
        ]);
    }
}
