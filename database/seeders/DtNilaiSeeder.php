<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DtNilaiSeeder extends Seeder
{
    public function run(): void
    {
        $mapelCodes = ['MAT001', 'BIG001', 'MP003', 'MP004', 'MP005', 'MP006', 'MP007', 'MP008', 'MP009', 'MP010'];

        for ($i = 1; $i <= 10; $i++) {
            $id = 10000 + $i;
            $idSiswaKelas = 8000 + $i;
            $kodeMapel = $mapelCodes[$i - 1];
            $nilai = 68 + ($i * 2);

            DB::table('dt_nilai')->updateOrInsert(
                ['ID_DT_NILAI' => $id],
                [
                    'ID_SISWA_KELAS' => $idSiswaKelas,
                    'KODE_MAPEL' => $kodeMapel,
                    'JENIS_NILAI' => 'Nilai Akhir',
                    'NILAI_KOMPONEN' => $nilai,
                ]
            );
        }
    }
}
