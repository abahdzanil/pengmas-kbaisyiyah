<?php

namespace Database\Seeders;

use App\Models\EducationHistory;
use App\Models\StaffMember;
use App\Models\StaffTraining;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RefreshTeacherProfilesSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            [
                'name' => 'Luluk Supraptinah, SE',
                'bio' => "Luluk Supraptinah, SE menjabat sebagai Kepala Sekolah KB 'Aisyiyah 2 Dau. Beliau mulai bertugas di KB pada tahun 2021.",
                'education' => [
                    [
                        'degree' => 'Sarjana Ekonomi (Akuntansi)',
                        'institution' => 'Universitas Muhammadiyah Malang',
                        'year' => '2001',
                    ],
                ],
                'items' => [
                    ['name' => 'Workshop “Pengembangan PAUD Berkearifan Lokal dalam Perspektif Kurikulum Merdeka” — HIMPAUDI Kecamatan Dau', 'year' => '2023'],
                    ['name' => 'Pembinaan dan Berbagi Praktik Baik “Pembelajaran, Asesmen dan Sosialisasi Akreditasi” — Pusat Kegiatan Guru (PKG) Kecamatan Dau', 'year' => '2025'],
                    ['name' => 'Diklat Berjenjang Tingkat Dasar (DIKSAR) — Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi; Direktorat Guru PAUD dan Pendidikan Masyarakat', 'year' => '2025'],
                    ['name' => 'Diklat Nasional “Modul Ajar MPLS Deep Learning PAUD: Strategi Meningkatkan Adaptasi Anak Didik Baru” — EDU KARYA bekerja sama dengan Universitas Negeri Malang (daring)', 'year' => '2025'],
                    ['name' => 'Workshop “Pembuatan Modul Ajar MPLS PAUD Sambut Anak Didik Baru Berbasis Deep Learning” — PAUD CERIA dan EDU KARYA (daring)', 'year' => '2025'],
                    ['name' => 'Praktik Baik “Mengenal Sinyal ADHD: Langkah Awal Guru PAUD dalam Mengidentifikasi Kebutuhan Khusus Anak” — PAUD CERIA dan EDU KARYA (daring)', 'year' => '2026'],
                    ['name' => 'Diklat Berjenjang Tingkat Lanjut (DIKJUT) — Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi; Direktorat Guru PAUD dan Pendidikan Masyarakat', 'year' => '2026'],
                    ['name' => 'Workshop “Simulasi Perkembangan Anak Usia Dini melalui Metode BERLIAN (Bermain Experiential Learning Anak) dalam Penurunan Risiko Stunting” — Majelis PAUD Dasmen dan Majelis Hukum dan HAM Pimpinan Cabang ‘Aisyiyah Dau', 'year' => '2026'],
                    ['name' => 'Pelatihan “Membangun Manajemen Profesional dan Lingkungan Belajar yang Sehat dan Aman” — Pimpinan Daerah Nasyiatul ‘Aisyiyah Kabupaten Malang dan Universitas Negeri Malang', 'year' => 'November 2026'],
                ],
            ],
            [
                'name' => 'Dian Rahmawati',
                'bio' => "Dian Rahmawati bertugas di bidang ekstrakurikuler KB 'Aisyiyah 2 Dau. Pendidikan terakhir beliau adalah SMA.",
                'education' => [
                    [
                        'degree' => 'SMA',
                        'institution' => 'Tidak tercantum dalam dokumen sumber',
                        'year' => null,
                    ],
                ],
                'items' => [
                    ['name' => 'Diklat Berjenjang Tingkat Dasar — Dinas Pendidikan Kota Batu dan Universitas Negeri Malang', 'year' => '2018'],
                    ['name' => 'Diklat Berjenjang Tingkat Dasar — Dinas Pendidikan Kota Batu dan Universitas Negeri Malang', 'year' => '2019'],
                    ['name' => 'Bimtek Pembekalan Pembimbing Praktik Tugas Mandiri Diksar — Direktorat Guru Pendidikan Anak Usia Dini', 'year' => '2021'],
                    ['name' => 'Seminar Internasional “Guru PAUD Kuat, Indonesia Hebat” — HIMPAUDI Pusat', 'year' => '2020'],
                    ['name' => 'Pelatihan Kepemimpinan — HIMPAUDI Jawa Timur', 'year' => '2023'],
                    ['name' => 'Workshop Guru Kreatif Literasi Baca, Tulis, dan Numerasi — HIMPAUDI Pusat', 'year' => '2022'],
                    ['name' => 'Seminar Nasional “Membangun Kolaborasi Mewujudkan Jatim Menuju PAUD Berkualitas Bebas Stunting” — HIMPAUDI Jawa Timur', 'year' => '2023'],
                    ['name' => 'Seminar Nasional “Strategi Membangun Brand Image Mutu Sekolah” — Kementerian Pendidikan dan Kebudayaan', 'year' => '2020'],
                    ['name' => 'Seminar Regional Penanganan Anak Berkebutuhan Khusus — PAUD Institute Jawa Timur', 'year' => '2017'],
                    ['name' => 'Workshop Penguatan Pembelajaran Berbasis STEAM — Dinas Pendidikan Kota Batu', 'year' => '2020'],
                    ['name' => 'Webinar “Melahirkan Pendidik melalui Guru Penggerak” — Kementerian Kebudayaan', 'year' => '2020'],
                    ['name' => 'Seminar Pengenalan Teknis dan Praktik Pramuka Siaga PAUD — HIMPAUDI Jawa Timur', 'year' => '2020'],
                    ['name' => 'Seminar Anti Kekerasan di Satuan PAUD — HIMPAUDI Pusat', 'year' => '2023'],
                    ['name' => 'Seminar Nasional Guru Kreatif Menginspirasi — HIMPAUDI DIY', 'year' => '2020'],
                    ['name' => 'Pelatihan Mendongeng dan Pembudayaan Gemar Membaca — Dinas Perpustakaan dan Kearsipan Kota Batu', 'year' => '2021'],
                    ['name' => 'Diklat Merancang Pembelajaran Kreatif Inovatif — Manajer YouTube', 'year' => '2023'],
                    ['name' => 'Seminar Nasional Substansi Tinjauan Implementasi Kurikulum Merdeka — Kementerian Pendidikan (Bapak Anies Baswedan)', 'year' => '2015'],
                    ['name' => 'Seminar Antisipasi dan Kesiagaan Bencana bagi Anak PAUD — HIMPAUDI Jawa Timur', 'year' => '2021'],
                    ['name' => 'Talkshow Minat Baca Anak Usia Dini — Dinas Perpustakaan Kabupaten Malang', 'year' => '2018'],
                    ['name' => 'Pelatihan Guruku Hebat — Yayasan Dana Al Falah Malang', 'year' => '2016'],
                    ['name' => 'Bimbingan Teknis Kepala PAUD Menuju Sekolah Bermutu — PAUD Institute Jawa Timur', 'year' => '2018'],
                    ['name' => 'Pelatihan Gerak dan Lagu — Dinas Pendidikan Kota Batu', 'year' => '2017'],
                    ['name' => 'Workshop Peningkatan SDM Kang Deden — Yayasan Hj. Qomariyah Firdaus', 'year' => '2022'],
                    ['name' => 'Webinar Penguatan Karakter Anak Usia Dini — Komisi Pemberantasan Korupsi (KPK)', 'year' => '2023'],
                    ['name' => 'Seminar Mengenal Sinyal ADHD — PAUD Ceria', 'year' => '2026'],
                    ['name' => 'Pelatihan Merancang Aktivitas Kokurikuler — Hari Belajar Guru', 'year' => '2026'],
                    ['name' => 'Workshop Satuan Pendidikan Aman Bencana — LLHPB dan MDMC Malang', 'year' => '2026'],
                    ['name' => 'Penghargaan — Penulis dan penyusun buku pedoman lembaga PAUD; Dinas Pendidikan Kota Batu', 'year' => '2018'],
                    ['name' => 'Penghargaan — Guru PAUD Inovatif (Askrindo PAUD Institute Award); Askrindo PAUD Institute', 'year' => '2021'],
                    ['name' => 'Penghargaan — Penulis buku “Bukan Perempuan Biasa: Perjuangan Seorang Guru”; Zahra Publisher', 'year' => null],
                    ['name' => 'Penghargaan — Partisipasi dan kontribusi program PAUD from Home; HIMPAUDI Pusat Jakarta', 'year' => '2020'],
                    ['name' => 'Penghargaan — Agen Penggerak Gerakan Pendidikan Keluarga; HIMPAUDI Pusat Jakarta', 'year' => '2020'],
                    ['name' => 'Penghargaan — Tari Rantak Sumebyar; Dinas Pendidikan Kota Batu', 'year' => '2019'],
                    ['name' => 'Penghargaan — Program “Rumahku Sekolahku”; Pusat Pendidikan Keluarga Provinsi', 'year' => '2020'],
                    ['name' => 'Penghargaan — Program “Bagaimana Mengenali Bakat dan Minat Anak”; Pusat Pendidikan Keluarga Provinsi', 'year' => '2020'],
                    ['name' => 'Penghargaan — Program “Mengasah Keterampilan Orang Tua Menggunakan Bahan di Rumah sebagai Media Belajar PAUD”; Pusat Pendidikan Keluarga Provinsi', 'year' => '2020'],
                    ['name' => 'Penghargaan — Program “Komunikasi Efektif”; Pusat Pendidikan Keluarga Provinsi', 'year' => '2020'],
                    ['name' => 'Penghargaan — Program “Solusi Pemberian Nutrisi untuk Pemenuhan Gizi pada Anak Usia Dini”; Pusat Pendidikan Keluarga Provinsi', 'year' => '2020'],
                    ['name' => 'Penghargaan — Menulis puisi “Ramadhan Kareem”; Dinas Pendidikan Provinsi', 'year' => '2026'],
                ],
            ],
        ];

        foreach ($profiles as $profile) {
            $member = StaffMember::query()->where('name', $profile['name'])->first();

            if (! $member) {
                continue;
            }

            DB::transaction(function () use ($member, $profile): void {
                $member->update(['bio' => $profile['bio']]);

                $member->educationHistories()->delete();
                foreach ($profile['education'] as $education) {
                    EducationHistory::query()->create([
                        'staff_member_id' => $member->id,
                        ...$education,
                    ]);
                }

                $member->trainings()->delete();
                foreach ($profile['items'] as $item) {
                    StaffTraining::query()->create([
                        'staff_member_id' => $member->id,
                        ...$item,
                    ]);
                }
            });
        }

        StaffMember::query()
            ->where('name', 'Luluk Supraptinah, S.E')
            ->whereDoesntHave('trainings')
            ->update(['status' => 'draft']);
    }
}
