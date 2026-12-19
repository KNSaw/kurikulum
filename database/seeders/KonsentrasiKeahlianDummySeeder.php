<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KonsentrasiKeahlianDummySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['ID_KONSENTRASI_KEAHLIAN' => 1, 'ID_PROG_KEAHLIAN' => 1, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Rekayasa Perangkat Lunak'],
            ['ID_KONSENTRASI_KEAHLIAN' => 2, 'ID_PROG_KEAHLIAN' => 1, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['ID_KONSENTRASI_KEAHLIAN' => 3, 'ID_PROG_KEAHLIAN' => 2, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Akuntansi dan Keuangan Lembaga'],
            ['ID_KONSENTRASI_KEAHLIAN' => 4, 'ID_PROG_KEAHLIAN' => 2, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Manajemen Perkantoran dan Layanan Bisnis'],
            ['ID_KONSENTRASI_KEAHLIAN' => 5, 'ID_PROG_KEAHLIAN' => 3, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Desain Komunikasi Visual'],
            ['ID_KONSENTRASI_KEAHLIAN' => 6, 'ID_PROG_KEAHLIAN' => 4, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Teknik Elektronika Industri'],
            ['ID_KONSENTRASI_KEAHLIAN' => 7, 'ID_PROG_KEAHLIAN' => 5, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Konsentrasi Umum'],
        ];

        foreach ($items as $item) {
            DB::table('ref_konsentrasi_keahlian')->updateOrInsert(
                ['ID_KONSENTRASI_KEAHLIAN' => $item['ID_KONSENTRASI_KEAHLIAN']],
                [
                    'ID_PROG_KEAHLIAN' => $item['ID_PROG_KEAHLIAN'],
                    'NAMA_KONSENTRASI_KEAHLIAN' => $item['NAMA_KONSENTRASI_KEAHLIAN'],
                    'IS_DELETE' => 0,
                ]
            );
        }
    }
}
