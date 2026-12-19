<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PresensiSiswaSeeder extends Seeder
{
    public function run(): void
    {
        $statusList = ['H', 'S', 'I', 'A'];
        $maxId = DB::table('presensi_siswa')->max('ID_PRESENSI_SISWA') ?? 11000;

        $jadwalList = DB::table('tr_jadwal')
            ->whereBetween('ID_TR_JADWAL', [6001, 6100])
            ->orderBy('ID_TR_JADWAL')
            ->get(['ID_TR_JADWAL', 'ID_KELAS']);

        foreach ($jadwalList as $jadwal) {
            $siswaKelasList = DB::table('siswa_kelas')
                ->where('ID_KELAS', $jadwal->ID_KELAS)
                ->orderBy('ID_SISWA_KELAS')
                ->get(['ID_SISWA_KELAS']);

            $rowNo = 0;
            foreach ($siswaKelasList as $siswaKelas) {
                $rowNo++;
                $status = $statusList[($rowNo - 1) % count($statusList)];

                $existing = DB::table('presensi_siswa')
                    ->where('ID_TR_JADWAL', $jadwal->ID_TR_JADWAL)
                    ->where('ID_SISWA_KELAS', $siswaKelas->ID_SISWA_KELAS)
                    ->first(['ID_PRESENSI_SISWA']);

                if ($existing) {
                    DB::table('presensi_siswa')
                        ->where('ID_PRESENSI_SISWA', $existing->ID_PRESENSI_SISWA)
                        ->update(['STATUS_PRESENSI_SISWA' => $status]);
                    continue;
                }

                $maxId++;
                DB::table('presensi_siswa')->insert([
                    'ID_PRESENSI_SISWA' => $maxId,
                    'ID_TR_JADWAL' => $jadwal->ID_TR_JADWAL,
                    'ID_SISWA_KELAS' => $siswaKelas->ID_SISWA_KELAS,
                    'STATUS_PRESENSI_SISWA' => $status,
                ]);
            }
        }
    }
}
