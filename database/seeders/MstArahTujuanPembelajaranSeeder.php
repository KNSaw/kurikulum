<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstArahTujuanPembelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $targetNip = DB::table('mst_karyawan')
            ->where('EMAIL_KARYAWAN', 'guru2@test.com')
            ->value('NIP_KARYAWAN') ?? 'GRU001';

        $items = [
            ['id_atp' => 1, 'kode_mapel' => 'MAT001', 'id_tujuan_pemb' => 1, 'deskripsi_atp' => 'Mengenalkan konsep algoritma dan pemrograman dasar'],
            ['id_atp' => 2, 'kode_mapel' => 'BIG001', 'id_tujuan_pemb' => 1, 'deskripsi_atp' => 'Menerapkan variabel dan tipe data dalam kasus nyata'],
            ['id_atp' => 3, 'kode_mapel' => 'MP003', 'id_tujuan_pemb' => 2, 'deskripsi_atp' => 'Menggunakan struktur kontrol untuk penyelesaian masalah'],
            ['id_atp' => 7101, 'kode_mapel' => 'MAT001', 'id_tujuan_pemb' => 6101, 'deskripsi_atp' => 'Mengarahkan pembelajaran konsep aljabar melalui latihan terstruktur.'],
            ['id_atp' => 7102, 'kode_mapel' => 'BIG001', 'id_tujuan_pemb' => 6102, 'deskripsi_atp' => 'Mengarahkan praktik speaking dasar melalui dialog berpasangan.'],
            ['id_atp' => 7103, 'kode_mapel' => 'MP003', 'id_tujuan_pemb' => 6103, 'deskripsi_atp' => 'Mengarahkan pengamatan ilmiah melalui eksperimen sederhana.'],
            ['id_atp' => 7104, 'kode_mapel' => 'MP004', 'id_tujuan_pemb' => 6104, 'deskripsi_atp' => 'Mengarahkan analisis teks melalui diskusi kelompok.'],
            ['id_atp' => 7105, 'kode_mapel' => 'MP005', 'id_tujuan_pemb' => 6105, 'deskripsi_atp' => 'Mengarahkan internalisasi nilai Pancasila melalui studi kasus.'],
            ['id_atp' => 7106, 'kode_mapel' => 'MP006', 'id_tujuan_pemb' => 6106, 'deskripsi_atp' => 'Mengarahkan logika pemrograman melalui penyusunan alur langkah.'],
            ['id_atp' => 7107, 'kode_mapel' => 'MP007', 'id_tujuan_pemb' => 6107, 'deskripsi_atp' => 'Mengarahkan gerak dasar olahraga melalui latihan bertahap.'],
            ['id_atp' => 7108, 'kode_mapel' => 'MP008', 'id_tujuan_pemb' => 6108, 'deskripsi_atp' => 'Mengarahkan apresiasi seni melalui observasi karya dan refleksi.'],
            ['id_atp' => 7109, 'kode_mapel' => 'MP009', 'id_tujuan_pemb' => 6109, 'deskripsi_atp' => 'Mengarahkan pemahaman sejarah melalui penyusunan timeline.'],
            ['id_atp' => 7110, 'kode_mapel' => 'MP010', 'id_tujuan_pemb' => 6110, 'deskripsi_atp' => 'Mengarahkan ide usaha melalui eksplorasi masalah di sekitar siswa.'],
        ];

        foreach ($items as $item) {
            $guruMapel = DB::table('guru_mapel')
                ->where('NIP_KARYAWAN', $targetNip)
                ->where('KODE_MAPEL', $item['kode_mapel'])
                ->first();

            DB::table('mst_arah_tujuan_pembelajaran')->updateOrInsert(
                ['ID_ATP' => $item['id_atp']],
                [
                    'ID_TUJUAN_PEMB' => $item['id_tujuan_pemb'],
                    'ID_GURU_MAPEL' => $guruMapel?->ID_GURU_MAPEL,
                    'DESKRIPSI_ATP' => $item['deskripsi_atp'],
                    'IS_DELETE' => 0,
                ]
            );
        }
    }
}
