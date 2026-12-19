<?php

namespace Database\Seeders;

use App\Models\MstMapel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstMapelSeeder extends Seeder
{
    public function run(): void
    {
        $idKurikulum = DB::table('mst_kurikulum')->value('ID_KURIKULUM');
        $idProg = DB::table('ref_program_keahlian')->value('ID_PROG_KEAHLIAN');
        $idKonsentrasi = DB::table('ref_konsentrasi_keahlian')->value('ID_KONSENTRASI_KEAHLIAN');

        $mapelList = [
            ['MAT001', 'Matematika'],
            ['BIG001', 'Bahasa Inggris'],
            ['MP003', 'IPA Terpadu'],
            ['MP004', 'Bahasa Indonesia'],
            ['MP005', 'PPKn'],
            ['MP006', 'Informatika'],
            ['MP007', 'PJOK'],
            ['MP008', 'Seni Budaya'],
            ['MP009', 'Sejarah'],
            ['MP010', 'Kewirausahaan'],
        ];

        foreach ($mapelList as [$kodeMapel, $namaMapel]) {
            MstMapel::updateOrCreate(
                ['KODE_MAPEL' => $kodeMapel],
                [
                    'ID_KURIKULUM' => $idKurikulum,
                    'ID_PROG_KEAHLIAN' => $idProg,
                    'ID_KONSENTRASI_KEAHLIAN' => $idKonsentrasi,
                    'KATEGORI_KEJURUAN' => 'UMUM',
                    'NAMA_MAPEL' => $namaMapel,
                    'JP' => 4,
                    'TOTAL_JP' => 4,
                    'FASE' => 'E',
                    'SEMESTER_MAPEL' => '1',
                    'IS_DELETE' => 0,
                ]
            );
        }
    }
}
