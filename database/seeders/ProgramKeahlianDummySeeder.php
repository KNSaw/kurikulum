<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgramKeahlianDummySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['ID_PROG_KEAHLIAN' => 1, 'ID_KURIKULUM' => 1, 'NAMA_PROG_KEAHLIAN' => 'Teknologi Informasi'],
            ['ID_PROG_KEAHLIAN' => 2, 'ID_KURIKULUM' => 1, 'NAMA_PROG_KEAHLIAN' => 'Bisnis dan Manajemen'],
            ['ID_PROG_KEAHLIAN' => 3, 'ID_KURIKULUM' => 2, 'NAMA_PROG_KEAHLIAN' => 'Seni dan Industri Kreatif'],
            ['ID_PROG_KEAHLIAN' => 4, 'ID_KURIKULUM' => 2, 'NAMA_PROG_KEAHLIAN' => 'Teknik Rekayasa'],
            ['ID_PROG_KEAHLIAN' => 5, 'ID_KURIKULUM' => 3, 'NAMA_PROG_KEAHLIAN' => 'Program Umum'],
        ];

        foreach ($items as $item) {
            DB::table('ref_program_keahlian')->updateOrInsert(
                ['ID_PROG_KEAHLIAN' => $item['ID_PROG_KEAHLIAN']],
                [
                    'ID_KURIKULUM' => $item['ID_KURIKULUM'],
                    'NAMA_PROG_KEAHLIAN' => $item['NAMA_PROG_KEAHLIAN'],
                    'IS_DELETE' => 0,
                ]
            );
        }
    }
}
