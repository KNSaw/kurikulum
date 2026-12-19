<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstKurikulumDummySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['ID_KURIKULUM' => 1, 'NAMA_KURIKULUM' => 'Kurikulum Merdeka SMK 2024', 'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2024/001', 'STATUS_KURIKULUM' => 'Aktif', 'IS_DELETE' => 0],
            ['ID_KURIKULUM' => 2, 'NAMA_KURIKULUM' => 'Kurikulum Operasional Sekolah 2025', 'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2025/014', 'STATUS_KURIKULUM' => 'Aktif', 'IS_DELETE' => 0],
            ['ID_KURIKULUM' => 3, 'NAMA_KURIKULUM' => 'Kurikulum 2013 Revisi', 'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2023/009', 'STATUS_KURIKULUM' => 'Non-aktif', 'IS_DELETE' => 0],
            ['ID_KURIKULUM' => 4, 'NAMA_KURIKULUM' => 'Kurikulum Transisi Vokasi 2024', 'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2024/017', 'STATUS_KURIKULUM' => 'Non-aktif', 'IS_DELETE' => 1],
            ['ID_KURIKULUM' => 5, 'NAMA_KURIKULUM' => 'Kurikulum Penguatan Projek', 'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2025/021', 'STATUS_KURIKULUM' => 'Aktif', 'IS_DELETE' => 0],
        ];

        foreach ($items as $item) {
            DB::table('mst_kurikulum')->updateOrInsert(
                ['ID_KURIKULUM' => $item['ID_KURIKULUM']],
                [
                    'NAMA_KURIKULUM' => $item['NAMA_KURIKULUM'],
                    'NO_SK_PENETAPAN' => $item['NO_SK_PENETAPAN'],
                    'STATUS_KURIKULUM' => $item['STATUS_KURIKULUM'],
                    'IS_DELETE' => $item['IS_DELETE'],
                ]
            );
        }
    }
}
