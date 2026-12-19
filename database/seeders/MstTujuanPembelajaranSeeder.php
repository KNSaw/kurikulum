<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstTujuanPembelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['ID_TUJUAN_PEMB' => 1, 'ID_CAP_PEMB' => 1, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu memahami konsep variabel dan tipe data'],
            ['ID_TUJUAN_PEMB' => 2, 'ID_CAP_PEMB' => 2, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu menerapkan struktur kontrol dalam pemrograman'],
            ['ID_TUJUAN_PEMB' => 6101, 'ID_CAP_PEMB' => 5101, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu menyelesaikan operasi bentuk aljabar sederhana.'],
            ['ID_TUJUAN_PEMB' => 6102, 'ID_CAP_PEMB' => 5102, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu memperkenalkan diri dan merespons sapaan dalam bahasa Inggris.'],
            ['ID_TUJUAN_PEMB' => 6103, 'ID_CAP_PEMB' => 5103, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu mencatat hasil pengamatan sederhana secara sistematis.'],
            ['ID_TUJUAN_PEMB' => 6104, 'ID_CAP_PEMB' => 5104, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu mengidentifikasi gagasan pokok pada teks eksposisi.'],
            ['ID_TUJUAN_PEMB' => 6105, 'ID_CAP_PEMB' => 5105, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu menjelaskan penerapan nilai Pancasila di lingkungan sekolah.'],
            ['ID_TUJUAN_PEMB' => 6106, 'ID_CAP_PEMB' => 5106, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu menyusun algoritma sederhana menggunakan pseudocode.'],
            ['ID_TUJUAN_PEMB' => 6107, 'ID_CAP_PEMB' => 5107, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu mempraktikkan gerak dasar permainan bola besar.'],
            ['ID_TUJUAN_PEMB' => 6108, 'ID_CAP_PEMB' => 5108, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu mengenali unsur ritme dan warna dalam karya seni.'],
            ['ID_TUJUAN_PEMB' => 6109, 'ID_CAP_PEMB' => 5109, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu menjelaskan kronologi peristiwa proklamasi kemerdekaan.'],
            ['ID_TUJUAN_PEMB' => 6110, 'ID_CAP_PEMB' => 5110, 'DESKRIPSI_TUJUAN_PEMB' => 'Siswa mampu merancang ide usaha sederhana berdasarkan kebutuhan sekitar.'],
        ];

        foreach ($items as $item) {
            DB::table('mst_tujuan_pembelajaran')->updateOrInsert(
                ['ID_TUJUAN_PEMB' => $item['ID_TUJUAN_PEMB']],
                [
                    'ID_CAP_PEMB' => $item['ID_CAP_PEMB'],
                    'DESKRIPSI_TUJUAN_PEMB' => $item['DESKRIPSI_TUJUAN_PEMB'],
                    'IS_DELETE' => 0,
                ]
            );
        }
    }
}
