<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\GuruMapel;
use App\Models\TrJadwal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TrJadwalSeeder extends Seeder
{
    public function run(): void
    {
        $targetNip = Karyawan::query()
            ->where('EMAIL_KARYAWAN', 'guru2@test.com')
            ->value('NIP_KARYAWAN') ?? 'GRU001';

        Karyawan::updateOrCreate(
            ['NIP_KARYAWAN' => $targetNip],
            [
                'NAMA_KARYAWAN' => 'Guru Matematika',
                'EMAIL_KARYAWAN' => 'guru2@test.com',
                'PASSWORD_KARYAWAN' => Hash::make('password123'),
                'JABATAN_FUNGSIONAL' => 'Guru Mapel',
                'IS_DELETE' => 0,
            ]
        );

        $mapelCodes = ['MAT001', 'BIG001', 'MP003', 'MP004', 'MP005', 'MP006', 'MP007', 'MP008', 'MP009', 'MP010'];
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        foreach ($mapelCodes as $idx => $kodeMapel) {
            GuruMapel::updateOrCreate(
                ['NIP_KARYAWAN' => $targetNip, 'KODE_MAPEL' => $kodeMapel],
                [
                    'NIP_KARYAWAN' => $targetNip,
                    'KODE_MAPEL' => $kodeMapel,
                ]
            );
        }

        $idJadwal = 6001;
        for ($idKelas = 101; $idKelas <= 110; $idKelas++) {
            foreach ($mapelCodes as $idx => $kodeMapel) {
                $hari = $hariList[($idKelas + $idx) % count($hariList)];
                $tanggal = now()->startOfMonth()->addDays($idJadwal - 6001)->format('Y-m-d 00:00:00');
                $jamMulai = sprintf('%02d:00:00', 7 + ($idx % 4));
                $jamSelesai = sprintf('%02d:30:00', 8 + ($idx % 4));

                $this->upsertJadwal($idJadwal, [
                    'NIP_KARYAWAN' => $targetNip,
                    'KODE_MAPEL' => $kodeMapel,
                    'ID_KELAS' => $idKelas,
                    'HARI_JADWAL' => $hari,
                    'TGL_JADWAL' => $tanggal,
                    'RUANGAN_MAPEL' => 'R-' . $idKelas,
                    'JAM_MULAI_MAPEL' => $jamMulai,
                    'JAM_SELESAI_MAPEL' => $jamSelesai,
                ]);

                $idJadwal++;
            }
        }
    }

    private function upsertJadwal(int $id, array $attributes): void
    {
        $jadwal = TrJadwal::firstOrNew(['ID_TR_JADWAL' => $id]);

        $jadwal->ID_TR_JADWAL = $id;
        $jadwal->NIP_KARYAWAN = $attributes['NIP_KARYAWAN'];
        $jadwal->KODE_MAPEL = $attributes['KODE_MAPEL'];
        $jadwal->ID_KELAS = $attributes['ID_KELAS'];
        $jadwal->HARI_JADWAL = $attributes['HARI_JADWAL'];
        $jadwal->TGL_JADWAL = $attributes['TGL_JADWAL'];
        $jadwal->RUANGAN_MAPEL = $attributes['RUANGAN_MAPEL'];
        $jadwal->JAM_MULAI_MAPEL = $attributes['JAM_MULAI_MAPEL'];
        $jadwal->JAM_SELESAI_MAPEL = $attributes['JAM_SELESAI_MAPEL'];
        $jadwal->save();
    }
}
