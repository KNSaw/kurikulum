<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RefTaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['KODE_TA' => 20201, 'TA' => '2020/2021', 'SEMESTER' => 'Ganjil', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20202, 'TA' => '2020/2021', 'SEMESTER' => 'Genap', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20211, 'TA' => '2021/2022', 'SEMESTER' => 'Ganjil', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20212, 'TA' => '2021/2022', 'SEMESTER' => 'Genap', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20221, 'TA' => '2022/2023', 'SEMESTER' => 'Ganjil', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20222, 'TA' => '2022/2023', 'SEMESTER' => 'Genap', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20231, 'TA' => '2023/2024', 'SEMESTER' => 'Ganjil', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20232, 'TA' => '2023/2024', 'SEMESTER' => 'Genap', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20241, 'TA' => '2024/2025', 'SEMESTER' => 'Ganjil', 'IS_CURRENT' => 0],
            ['KODE_TA' => 20242, 'TA' => '2024/2025', 'SEMESTER' => 'Genap', 'IS_CURRENT' => 1],
        ];

        foreach ($items as $item) {
            DB::table('ref_ta')->updateOrInsert(
                ['KODE_TA' => $item['KODE_TA']],
                [
                    'TA' => $item['TA'],
                    'SEMESTER' => $item['SEMESTER'],
                    'IS_CURRENT' => $item['IS_CURRENT'],
                ]
            );
        }
    }
}
