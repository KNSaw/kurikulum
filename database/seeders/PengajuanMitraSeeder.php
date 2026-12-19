<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengajuanMitraSeeder extends Seeder
{
    public function run(): void
    {
        $targetSiswaId = (string) (DB::table('mst_siswa')
            ->where('NISN_SISWA', '9900000002')
            ->value('ID_SISWA_TETAP') ?? 7002);

        $items = [
            [
                'ID_PENGAJUAN' => 1,
                'ID_SISWA' => $targetSiswaId,
                'ID_MITRA_PKL' => 1,
                'STATUS_PENGAJUAN' => 'Pengajuan',
                'CATATAN' => 'Saya berminat PKL di bidang frontend development.',
                'created_at' => '2026-05-01 08:00:00',
                'updated_at' => '2026-05-01 08:00:00',
            ],
            [
                'ID_PENGAJUAN' => 2,
                'ID_SISWA' => $targetSiswaId,
                'ID_MITRA_PKL' => 2,
                'STATUS_PENGAJUAN' => 'Aktif',
                'CATATAN' => 'Pengajuan disetujui oleh koordinator PKL.',
                'created_at' => '2026-04-24 09:30:00',
                'updated_at' => '2026-04-24 09:30:00',
            ],
            [
                'ID_PENGAJUAN' => 3,
                'ID_SISWA' => $targetSiswaId,
                'ID_MITRA_PKL' => 3,
                'STATUS_PENGAJUAN' => 'Tidak Relevan',
                'CATATAN' => 'Dibatalkan karena kuota mitra sudah penuh.',
                'created_at' => '2026-04-18 10:15:00',
                'updated_at' => '2026-04-18 10:15:00',
            ],
        ];

        foreach ($items as $item) {
            DB::table('pengajuan_mitra')->updateOrInsert(
                ['ID_PENGAJUAN' => $item['ID_PENGAJUAN']],
                $item
            );
        }
    }
}
