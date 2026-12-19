<?php

namespace Database\Seeders;

use App\Models\MstKelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstKelasSeeder extends Seeder
{
    public function run(): void
    {
        $idTingkat = DB::table('mst_tingkat')->value('ID_TINGKAT');

        for ($i = 1; $i <= 10; $i++) {
            $idKelas = 100 + $i;
            $kodeKelas = 'X' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            MstKelas::updateOrCreate(
                ['ID_KELAS' => $idKelas],
                [
                    'ID_TINGKAT' => $idTingkat,
                    'KODE_KELAS' => $kodeKelas,
                    'IS_DELETE' => 0,
                ]
            );
        }
    }
}
