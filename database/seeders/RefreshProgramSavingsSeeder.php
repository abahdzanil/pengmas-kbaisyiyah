<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class RefreshProgramSavingsSeeder extends Seeder
{
    public function run(): void
    {
        Program::query()
            ->where('slug', 'tabungan-filantropis-lazismu')
            ->update([
                'body' => '<p>Tabungan Filantropis LAZISMU tercantum sebagai salah satu program unggulan KB Aisyiyah 2 Dau. Program ini mengenalkan nilai kepedulian dan berbagi kepada anak melalui kegiatan filantropi.</p><h2>Cara menabung dan bersedekah</h2><p>Ananda diingatkan untuk membawa uang receh untuk belajar bersedekah setiap hari. Di akhir bulan berjalan, uang sedekah diambil oleh pihak LAZISMU.</p>',
            ]);
    }
}
