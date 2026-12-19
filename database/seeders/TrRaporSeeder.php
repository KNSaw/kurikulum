<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrRaporSeeder extends Seeder
{
    public function run(): void
    {
        $mapelCodes = ['MAT001', 'BIG001', 'MP003', 'MP004', 'MP005', 'MP006', 'MP007', 'MP008', 'MP009', 'MP010'];

        for ($i = 1; $i <= 10; $i++) {
            $id = 12000 + $i;
            $idSiswaKelas = 8000 + $i;
            $kodeMapel = $mapelCodes[$i - 1];
            $nilaiAkhir = 68 + ($i * 2);

            DB::table('tr_rapor')->updateOrInsert(
                ['ID_TR_RAPOR' => $id],
                [
                    'ID_SISWA_KELAS' => $idSiswaKelas,
                    'KODE_MAPEL' => $kodeMapel,
                    'NILAI_AKHIR_MAPEL' => $nilaiAkhir,
                ]
            );
        }
    }
}
