<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MitraPklSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'ID_MITRA_PKL' => 1,
                'NAMA_MITRA_PKL' => 'PT Teknologi Maju',
                'STATUS_MITRA_PKL' => 'Pengajuan',
                'ALAMAT_MITRA_PKL' => 'Jl. Kaliurang No. 12, Yogyakarta',
                'NO_TELP_MITRA_PKL' => '081234567890',
                'JARAK_TEMPAT_PKL' => 5.5,
                'NO_MOU_PKL' => null,
            ],
            [
                'ID_MITRA_PKL' => 2,
                'NAMA_MITRA_PKL' => 'CV Media Kreatif',
                'STATUS_MITRA_PKL' => 'Aktif',
                'ALAMAT_MITRA_PKL' => 'Jl. Magelang No. 45, Sleman',
                'NO_TELP_MITRA_PKL' => '081234567891',
                'JARAK_TEMPAT_PKL' => 7.2,
                'NO_MOU_PKL' => 'MOU-PKL-2026-002',
            ],
            [
                'ID_MITRA_PKL' => 3,
                'NAMA_MITRA_PKL' => 'Bengkel Komputer Nusantara',
                'STATUS_MITRA_PKL' => 'Tidak Relevan',
                'ALAMAT_MITRA_PKL' => 'Jl. Gejayan No. 7, Yogyakarta',
                'NO_TELP_MITRA_PKL' => '081234567892',
                'JARAK_TEMPAT_PKL' => 4.8,
                'NO_MOU_PKL' => null,
            ],
        ];

        foreach ($items as $item) {
            DB::table('mitra_pkl')->updateOrInsert(
                ['ID_MITRA_PKL' => $item['ID_MITRA_PKL']],
                $item
            );
        }
    }
}
