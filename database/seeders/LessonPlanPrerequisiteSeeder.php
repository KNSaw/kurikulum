<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LessonPlanPrerequisiteSeeder extends Seeder
{
    public function run(): void
    {
        $targetNip = DB::table('mst_karyawan')
            ->where('EMAIL_KARYAWAN', 'guru2@test.com')
            ->value('NIP_KARYAWAN') ?? 'GRU001';

        DB::table('mst_karyawan')->updateOrInsert(
            ['NIP_KARYAWAN' => $targetNip],
            [
                'NAMA_KARYAWAN' => 'Guru Lesson Plan',
                'EMAIL_KARYAWAN' => 'guru2@test.com',
                'PASSWORD_KARYAWAN' => Hash::make('password123'),
                'JABATAN_FUNGSIONAL' => 'guru',
                'IS_DELETE' => 0,
            ]
        );

        $mapels = DB::table('mst_mapel')
            ->select('KODE_MAPEL')
            ->orderBy('KODE_MAPEL')
            ->limit(10)
            ->get();

        foreach ($mapels as $index => $mapel) {
            $existing = DB::table('guru_mapel')
                ->where('NIP_KARYAWAN', $targetNip)
                ->where('KODE_MAPEL', $mapel->KODE_MAPEL)
                ->first();

            if ($existing) {
                continue;
            }

            $nextId = (DB::table('guru_mapel')->max('ID_GURU_MAPEL') ?? 0) + 1;

            DB::table('guru_mapel')->insert([
                'ID_GURU_MAPEL' => $nextId,
                'NIP_KARYAWAN' => $targetNip,
                'KODE_MAPEL' => $mapel->KODE_MAPEL,
            ]);
        }
    }
}
