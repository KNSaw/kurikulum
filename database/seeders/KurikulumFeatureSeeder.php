<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KurikulumFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $kurikulumItems = [
            [
                'ID_KURIKULUM' => 1,
                'NAMA_KURIKULUM' => 'Kurikulum Merdeka SMK 2024',
                'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2024/001',
                'STATUS_KURIKULUM' => 'Aktif',
                'IS_DELETE' => 0,
            ],
            [
                'ID_KURIKULUM' => 2,
                'NAMA_KURIKULUM' => 'Kurikulum Operasional Sekolah 2025',
                'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2025/014',
                'STATUS_KURIKULUM' => 'Aktif',
                'IS_DELETE' => 0,
            ],
            [
                'ID_KURIKULUM' => 3,
                'NAMA_KURIKULUM' => 'Kurikulum 2013 Revisi',
                'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2023/009',
                'STATUS_KURIKULUM' => 'Non-aktif',
                'IS_DELETE' => 0,
            ],
            [
                'ID_KURIKULUM' => 4,
                'NAMA_KURIKULUM' => 'Kurikulum Transisi Vokasi 2024',
                'NO_SK_PENETAPAN' => '421.5/SK-KUR/SMK/2024/017',
                'STATUS_KURIKULUM' => 'Non-aktif',
                'IS_DELETE' => 1,
            ],
        ];

        foreach ($kurikulumItems as $item) {
            DB::table('mst_kurikulum')->updateOrInsert(
                ['ID_KURIKULUM' => $item['ID_KURIKULUM']],
                [
                    'NAMA_KURIKULUM' => $item['NAMA_KURIKULUM'],
                    'NO_SK_PENETAPAN' => $item['NO_SK_PENETAPAN'],
                    'STATUS_KURIKULUM' => $item['STATUS_KURIKULUM'],
                    'IS_DELETE' => $item['IS_DELETE'],
                ]
            );
        }

        $programItems = [
            ['ID_PROG_KEAHLIAN' => 1, 'ID_KURIKULUM' => 1, 'NAMA_PROG_KEAHLIAN' => 'Teknologi Informasi'],
            ['ID_PROG_KEAHLIAN' => 2, 'ID_KURIKULUM' => 1, 'NAMA_PROG_KEAHLIAN' => 'Bisnis dan Manajemen'],
            ['ID_PROG_KEAHLIAN' => 3, 'ID_KURIKULUM' => 2, 'NAMA_PROG_KEAHLIAN' => 'Seni dan Industri Kreatif'],
            ['ID_PROG_KEAHLIAN' => 4, 'ID_KURIKULUM' => 2, 'NAMA_PROG_KEAHLIAN' => 'Teknik Rekayasa'],
            ['ID_PROG_KEAHLIAN' => 5, 'ID_KURIKULUM' => 3, 'NAMA_PROG_KEAHLIAN' => 'Program Umum'],
        ];

        foreach ($programItems as $item) {
            DB::table('ref_program_keahlian')->updateOrInsert(
                ['ID_PROG_KEAHLIAN' => $item['ID_PROG_KEAHLIAN']],
                [
                    'ID_KURIKULUM' => $item['ID_KURIKULUM'],
                    'NAMA_PROG_KEAHLIAN' => $item['NAMA_PROG_KEAHLIAN'],
                    'IS_DELETE' => 0,
                ]
            );
        }

        $konsentrasiItems = [
            ['ID_KONSENTRASI_KEAHLIAN' => 1, 'ID_PROG_KEAHLIAN' => 1, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Rekayasa Perangkat Lunak'],
            ['ID_KONSENTRASI_KEAHLIAN' => 2, 'ID_PROG_KEAHLIAN' => 1, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['ID_KONSENTRASI_KEAHLIAN' => 3, 'ID_PROG_KEAHLIAN' => 2, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Akuntansi dan Keuangan Lembaga'],
            ['ID_KONSENTRASI_KEAHLIAN' => 4, 'ID_PROG_KEAHLIAN' => 2, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Manajemen Perkantoran dan Layanan Bisnis'],
            ['ID_KONSENTRASI_KEAHLIAN' => 5, 'ID_PROG_KEAHLIAN' => 3, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Desain Komunikasi Visual'],
            ['ID_KONSENTRASI_KEAHLIAN' => 6, 'ID_PROG_KEAHLIAN' => 4, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Teknik Elektronika Industri'],
            ['ID_KONSENTRASI_KEAHLIAN' => 7, 'ID_PROG_KEAHLIAN' => 5, 'NAMA_KONSENTRASI_KEAHLIAN' => 'Konsentrasi Umum'],
        ];

        foreach ($konsentrasiItems as $item) {
            DB::table('ref_konsentrasi_keahlian')->updateOrInsert(
                ['ID_KONSENTRASI_KEAHLIAN' => $item['ID_KONSENTRASI_KEAHLIAN']],
                [
                    'ID_PROG_KEAHLIAN' => $item['ID_PROG_KEAHLIAN'],
                    'NAMA_KONSENTRASI_KEAHLIAN' => $item['NAMA_KONSENTRASI_KEAHLIAN'],
                    'IS_DELETE' => 0,
                ]
            );
        }

        $mapelItems = [
            [
                'KODE_MAPEL' => 'KM-RPL-001',
                'ID_KURIKULUM' => 1,
                'ID_PROG_KEAHLIAN' => 1,
                'ID_KONSENTRASI_KEAHLIAN' => 1,
                'KATEGORI_KEJURUAN' => 'C1',
                'NAMA_MAPEL' => 'Dasar-dasar Pemrograman',
                'JP' => 4,
                'TOTAL_JP' => 144,
                'FASE' => 'E',
                'SEMESTER_MAPEL' => '10',
                'IS_DELETE' => 0,
            ],
            [
                'KODE_MAPEL' => 'KM-RPL-002',
                'ID_KURIKULUM' => 1,
                'ID_PROG_KEAHLIAN' => 1,
                'ID_KONSENTRASI_KEAHLIAN' => 1,
                'KATEGORI_KEJURUAN' => 'C2',
                'NAMA_MAPEL' => 'Pemrograman Web',
                'JP' => 5,
                'TOTAL_JP' => 180,
                'FASE' => 'F',
                'SEMESTER_MAPEL' => '11',
                'IS_DELETE' => 0,
            ],
            [
                'KODE_MAPEL' => 'KM-TJKT-001',
                'ID_KURIKULUM' => 1,
                'ID_PROG_KEAHLIAN' => 1,
                'ID_KONSENTRASI_KEAHLIAN' => 2,
                'KATEGORI_KEJURUAN' => 'C2',
                'NAMA_MAPEL' => 'Administrasi Sistem Jaringan',
                'JP' => 5,
                'TOTAL_JP' => 180,
                'FASE' => 'F',
                'SEMESTER_MAPEL' => '11',
                'IS_DELETE' => 0,
            ],
            [
                'KODE_MAPEL' => 'KM-AKL-001',
                'ID_KURIKULUM' => 1,
                'ID_PROG_KEAHLIAN' => 2,
                'ID_KONSENTRASI_KEAHLIAN' => 3,
                'KATEGORI_KEJURUAN' => 'C1',
                'NAMA_MAPEL' => 'Akuntansi Dasar',
                'JP' => 4,
                'TOTAL_JP' => 144,
                'FASE' => 'E',
                'SEMESTER_MAPEL' => '10',
                'IS_DELETE' => 0,
            ],
            [
                'KODE_MAPEL' => 'KOS-DKV-001',
                'ID_KURIKULUM' => 2,
                'ID_PROG_KEAHLIAN' => 3,
                'ID_KONSENTRASI_KEAHLIAN' => 5,
                'KATEGORI_KEJURUAN' => 'C3',
                'NAMA_MAPEL' => 'Desain Komunikasi Visual Dasar',
                'JP' => 5,
                'TOTAL_JP' => 180,
                'FASE' => 'E',
                'SEMESTER_MAPEL' => '10',
                'IS_DELETE' => 0,
            ],
            [
                'KODE_MAPEL' => 'KOS-TEI-001',
                'ID_KURIKULUM' => 2,
                'ID_PROG_KEAHLIAN' => 4,
                'ID_KONSENTRASI_KEAHLIAN' => 6,
                'KATEGORI_KEJURUAN' => 'C3',
                'NAMA_MAPEL' => 'Sistem Kendali Elektronika',
                'JP' => 6,
                'TOTAL_JP' => 216,
                'FASE' => 'F',
                'SEMESTER_MAPEL' => '12',
                'IS_DELETE' => 0,
            ],
            [
                'KODE_MAPEL' => 'K13-UMUM-001',
                'ID_KURIKULUM' => 3,
                'ID_PROG_KEAHLIAN' => 5,
                'ID_KONSENTRASI_KEAHLIAN' => 7,
                'KATEGORI_KEJURUAN' => 'A',
                'NAMA_MAPEL' => 'Matematika',
                'JP' => 4,
                'TOTAL_JP' => 144,
                'FASE' => 'E',
                'SEMESTER_MAPEL' => '10',
                'IS_DELETE' => 0,
            ],
        ];

        foreach ($mapelItems as $item) {
            DB::table('mst_mapel')->updateOrInsert(
                ['KODE_MAPEL' => $item['KODE_MAPEL']],
                [
                    'ID_KURIKULUM' => $item['ID_KURIKULUM'],
                    'ID_PROG_KEAHLIAN' => $item['ID_PROG_KEAHLIAN'],
                    'ID_KONSENTRASI_KEAHLIAN' => $item['ID_KONSENTRASI_KEAHLIAN'],
                    'KATEGORI_KEJURUAN' => $item['KATEGORI_KEJURUAN'],
                    'NAMA_MAPEL' => $item['NAMA_MAPEL'],
                    'JP' => $item['JP'],
                    'TOTAL_JP' => $item['TOTAL_JP'],
                    'FASE' => $item['FASE'],
                    'SEMESTER_MAPEL' => $item['SEMESTER_MAPEL'],
                    'IS_DELETE' => $item['IS_DELETE'],
                ]
            );
        }
    }
}
