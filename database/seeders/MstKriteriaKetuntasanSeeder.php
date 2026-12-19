<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstKriteriaKetuntasanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'ID_KKTP' => 9201,
                'ID_ATP' => 7101,
                'ID_MODUL_AJAR' => 9101,
                'INTERVAL_NILAI' => '90-100',
                'DESKRIPSI_INTERVAL' => 'Sangat tuntas pada operasi aljabar dan penyederhanaan bentuk.',
            ],
            [
                'ID_KKTP' => 9202,
                'ID_ATP' => 7102,
                'ID_MODUL_AJAR' => 9102,
                'INTERVAL_NILAI' => '85-100',
                'DESKRIPSI_INTERVAL' => 'Mampu melakukan dialog perkenalan dan sapaan sederhana dengan lancar.',
            ],
            [
                'ID_KKTP' => 9203,
                'ID_ATP' => 7103,
                'ID_MODUL_AJAR' => 9103,
                'INTERVAL_NILAI' => '80-100',
                'DESKRIPSI_INTERVAL' => 'Mampu mengamati, mencatat, dan menjelaskan hasil pengamatan sederhana.',
            ],
            [
                'ID_KKTP' => 9204,
                'ID_ATP' => 7104,
                'ID_MODUL_AJAR' => 9104,
                'INTERVAL_NILAI' => '78-100',
                'DESKRIPSI_INTERVAL' => 'Mampu mengidentifikasi gagasan pokok dan struktur teks eksposisi.',
            ],
            [
                'ID_KKTP' => 9205,
                'ID_ATP' => 7105,
                'ID_MODUL_AJAR' => 9105,
                'INTERVAL_NILAI' => '80-100',
                'DESKRIPSI_INTERVAL' => 'Mampu menunjukkan contoh penerapan nilai Pancasila di sekolah.',
            ],
            [
                'ID_KKTP' => 9206,
                'ID_ATP' => 7106,
                'ID_MODUL_AJAR' => 9106,
                'INTERVAL_NILAI' => '82-100',
                'DESKRIPSI_INTERVAL' => 'Mampu menyusun pseudocode dan flowchart untuk masalah sederhana.',
            ],
            [
                'ID_KKTP' => 9207,
                'ID_ATP' => 7107,
                'ID_MODUL_AJAR' => 9107,
                'INTERVAL_NILAI' => '75-100',
                'DESKRIPSI_INTERVAL' => 'Mampu mempraktikkan gerak dasar permainan dengan teknik yang benar.',
            ],
            [
                'ID_KKTP' => 9208,
                'ID_ATP' => 7108,
                'ID_MODUL_AJAR' => 9108,
                'INTERVAL_NILAI' => '78-100',
                'DESKRIPSI_INTERVAL' => 'Mampu mengapresiasi unsur warna, garis, dan ritme dalam karya seni.',
            ],
            [
                'ID_KKTP' => 9209,
                'ID_ATP' => 7109,
                'ID_MODUL_AJAR' => 9109,
                'INTERVAL_NILAI' => '80-100',
                'DESKRIPSI_INTERVAL' => 'Mampu menyusun kronologi peristiwa sejarah secara runtut.',
            ],
            [
                'ID_KKTP' => 9210,
                'ID_ATP' => 7110,
                'ID_MODUL_AJAR' => 9110,
                'INTERVAL_NILAI' => '80-100',
                'DESKRIPSI_INTERVAL' => 'Mampu mengidentifikasi peluang usaha sederhana dari lingkungan sekitar.',
            ],
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($items as $item) {
            DB::table('mst_kriteria_ketuntasan')->updateOrInsert(
                ['ID_KKTP' => $item['ID_KKTP']],
                [
                    'ID_ATP' => $item['ID_ATP'],
                    'ID_MODUL_AJAR' => $item['ID_MODUL_AJAR'],
                    'INTERVAL_NILAI' => $item['INTERVAL_NILAI'],
                    'DESKRIPSI_INTERVAL' => $item['DESKRIPSI_INTERVAL'],
                    'IS_DELETE' => 0,
                ]
            );
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
