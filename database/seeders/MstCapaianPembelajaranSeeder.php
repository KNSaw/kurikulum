<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstCapaianPembelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['ID_CAP_PEMB' => 1, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik mampu memahami dan menerapkan konsep dasar algoritma', 'ELEMEN_CAP_PEMB' => 'Pemrograman Dasar'],
            ['ID_CAP_PEMB' => 2, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik mampu membangun aplikasi berbasis logika', 'ELEMEN_CAP_PEMB' => 'Rekayasa Perangkat Lunak'],
            ['ID_CAP_PEMB' => 5101, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik memahami konsep dasar aljabar dan penerapannya.', 'ELEMEN_CAP_PEMB' => 'Pemahaman Konsep'],
            ['ID_CAP_PEMB' => 5102, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik mampu memahami teks interaksi sederhana berbahasa Inggris.', 'ELEMEN_CAP_PEMB' => 'Literasi'],
            ['ID_CAP_PEMB' => 5103, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik mengenali prinsip dasar pengamatan ilmiah.', 'ELEMEN_CAP_PEMB' => 'Observasi'],
            ['ID_CAP_PEMB' => 5104, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik mampu menganalisis struktur teks bahasa Indonesia.', 'ELEMEN_CAP_PEMB' => 'Analisis Teks'],
            ['ID_CAP_PEMB' => 5105, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik memahami nilai dasar Pancasila dalam kehidupan sehari-hari.', 'ELEMEN_CAP_PEMB' => 'Karakter'],
            ['ID_CAP_PEMB' => 5106, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik memahami logika dasar pemrograman.', 'ELEMEN_CAP_PEMB' => 'Berpikir Komputasional'],
            ['ID_CAP_PEMB' => 5107, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik memahami kebugaran jasmani dan gerak dasar olahraga.', 'ELEMEN_CAP_PEMB' => 'Keterampilan Motorik'],
            ['ID_CAP_PEMB' => 5108, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik mengapresiasi unsur seni rupa dan musik.', 'ELEMEN_CAP_PEMB' => 'Apresiasi Seni'],
            ['ID_CAP_PEMB' => 5109, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik memahami peristiwa sejarah penting Indonesia.', 'ELEMEN_CAP_PEMB' => 'Pemahaman Historis'],
            ['ID_CAP_PEMB' => 5110, 'DESKRIPSI_CAP_PEMB' => 'Peserta didik mengenali dasar perencanaan usaha sederhana.', 'ELEMEN_CAP_PEMB' => 'Kewirausahaan'],
        ];

        foreach ($items as $item) {
            DB::table('mst_capaian_pembelajaran')->updateOrInsert(
                ['ID_CAP_PEMB' => $item['ID_CAP_PEMB']],
                [
                    'DESKRIPSI_CAP_PEMB' => $item['DESKRIPSI_CAP_PEMB'],
                    'ELEMEN_CAP_PEMB' => $item['ELEMEN_CAP_PEMB'],
                    'IS_DELETE' => 0,
                ]
            );
        }
    }
}
