<?php

namespace Database\Seeders;

use App\Models\SiswaKelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaKelasSeeder extends Seeder
{
    public function run(): void
    {
        $kodeTa = DB::table('ref_ta')
            ->where('IS_CURRENT', 1)
            ->value('KODE_TA');

        if (!$kodeTa) {
            $kodeTa = DB::table('ref_ta')->orderByDesc('KODE_TA')->value('KODE_TA');
        }
        $firstNames = [
            'Andi',
            'Budi',
            'Citra',
            'Dimas',
            'Eka',
            'Fajar',
            'Gita',
            'Hendra',
            'Intan',
            'Joko',
            'Kirana',
            'Luthfi',
            'Maya',
            'Nanda',
            'Oki',
            'Putri',
            'Raka',
            'Salsa',
            'Tegar',
            'Vina',
        ];
        $lastNames = [
            'Pratama',
            'Santoso',
            'Lestari',
            'Saputra',
            'Novitasari',
            'Ramadhan',
            'Maharani',
            'Wijaya',
            'Permata',
            'Susilo',
            'Nugraha',
            'Kusuma',
            'Hakim',
            'Aulia',
            'Firmansyah',
        ];

        $index = 0;
        for ($kelas = 1; $kelas <= 10; $kelas++) {
            $idKelas = 100 + $kelas;

            for ($urutan = 1; $urutan <= 15; $urutan++) {
                $index++;
                $idSiswaTetap = 7000 + $index;
                $idSiswaKelas = 8000 + $index;
                $nisn = str_pad((string) (9900000000 + $index), 10, '0', STR_PAD_LEFT);
                $namaDepan = $firstNames[($index - 1) % count($firstNames)];
                $namaBelakang = $lastNames[($index - 1) % count($lastNames)];
                $nama = $namaDepan . ' ' . $namaBelakang . ' ' . $kelas . $urutan;

                DB::table('mst_siswa')->updateOrInsert(
                    ['ID_SISWA_TETAP' => $idSiswaTetap],
                    [
                        'KODE_TA' => $kodeTa,
                        'NISN_SISWA' => $nisn,
                        'NAMA_SISWA_TETAP' => $nama,
                        'PASSWORD_SISWA' => Hash::make('password123'),
                        'NAMA_AYAH_SISWA' => 'Bapak ' . $namaDepan . ' ' . $namaBelakang,
                        'NAMA_IBU_SISWA' => 'Ibu ' . $namaDepan . ' ' . $namaBelakang,
                        'IS_DELETE' => 0,
                    ]
                );

                SiswaKelas::updateOrCreate(
                    ['ID_SISWA_KELAS' => $idSiswaKelas],
                    [
                        'ID_SISWA_TETAP' => $idSiswaTetap,
                        'ID_KELAS' => $idKelas,
                        'KODE_TA' => $kodeTa,
                    ]
                );
            }
        }
    }
}
