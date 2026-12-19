<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MasterAkademikSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mst_karyawan')->updateOrInsert(
            ['NIP_KARYAWAN' => 'GRU001'],
            [
                'NAMA_KARYAWAN' => 'Guru Matematika',
                'EMAIL_KARYAWAN' => 'guru.mapel@test.com',
                'PASSWORD_KARYAWAN' => Hash::make('password123'),
                'JABATAN_FUNGSIONAL' => 'Guru Mapel',
                'IS_DELETE' => 0,
            ]
        );

        DB::table('mst_karyawan')->updateOrInsert(
            ['NIP_KARYAWAN' => 'WKL001'],
            [
                'NAMA_KARYAWAN' => 'Wali Kelas X',
                'EMAIL_KARYAWAN' => 'wali.kelas@test.com',
                'PASSWORD_KARYAWAN' => Hash::make('password123'),
                'JABATAN_FUNGSIONAL' => 'Wali Kelas',
                'IS_DELETE' => 0,
            ]
        );

        DB::table('mst_kelas')->updateOrInsert(
            ['ID_KELAS' => 101],
            [
                'ID_TINGKAT' => 10,
                'KODE_KELAS' => 'X1A',
                'KUOTA_KELAS' => 36,
                'IS_DELETE' => 0,
            ]
        );

        DB::table('mst_mapel')->updateOrInsert(
            ['KODE_MAPEL' => 'MAT001'],
            [
                'NAMA_MAPEL' => 'Matematika',
                'SEMESTER_MAPEL' => '1',
                'IS_DELETE' => 0,
            ]
        );

        DB::table('mst_mapel')->updateOrInsert(
            ['KODE_MAPEL' => 'BIG001'],
            [
                'NAMA_MAPEL' => 'Bahasa Inggris',
                'SEMESTER_MAPEL' => '1',
                'IS_DELETE' => 0,
            ]
        );

        DB::table('guru_mapel')->updateOrInsert(
            ['ID_GURU_MAPEL' => 9001],
            [
                'NIP_KARYAWAN' => 'GRU001',
                'KODE_MAPEL' => 'MAT001',
            ]
        );

        DB::table('guru_mapel')->updateOrInsert(
            ['ID_GURU_MAPEL' => 9002],
            [
                'NIP_KARYAWAN' => 'GRU001',
                'KODE_MAPEL' => 'BIG001',
            ]
        );

        DB::table('mst_siswa')->updateOrInsert(
            ['ID_SISWA_TETAP' => 7001],
            [
                'KODE_TA' => 2026,
                'NISN_SISWA' => '9900000001',
                'NAMA_SISWA_TETAP' => 'Andi Pratama',
                'PASSWORD_SISWA' => Hash::make('password123'),
                'NAMA_AYAH_SISWA' => 'Bapak Andi',
                'NAMA_IBU_SISWA' => 'Ibu Andi',
                'IS_DELETE' => 0,
            ]
        );

        DB::table('mst_siswa')->updateOrInsert(
            ['ID_SISWA_TETAP' => 7002],
            [
                'KODE_TA' => 2026,
                'NISN_SISWA' => '9900000002',
                'NAMA_SISWA_TETAP' => 'Budi Santoso',
                'PASSWORD_SISWA' => Hash::make('password123'),
                'NAMA_AYAH_SISWA' => 'Bapak Budi',
                'NAMA_IBU_SISWA' => 'Ibu Budi',
                'IS_DELETE' => 0,
            ]
        );

        DB::table('siswa_kelas')->updateOrInsert(
            ['ID_SISWA_KELAS' => 8001],
            [
                'ID_SISWA_TETAP' => 7001,
                'ID_KELAS' => 101,
                'KODE_TA' => 2026,
            ]
        );

        DB::table('siswa_kelas')->updateOrInsert(
            ['ID_SISWA_KELAS' => 8002],
            [
                'ID_SISWA_TETAP' => 7002,
                'ID_KELAS' => 101,
                'KODE_TA' => 2026,
            ]
        );

        DB::table('tr_jadwal')->updateOrInsert(
            ['ID_TR_JADWAL' => 6001],
            [
                'NIP_KARYAWAN' => 'GRU001',
                'KODE_MAPEL' => 'MAT001',
                'ID_KELAS' => 101,
                'HARI_JADWAL' => 'Senin',
                'TGL_JADWAL' => '2026-04-06 00:00:00',
                'RUANGAN_MAPEL' => 'R-101',
                'JAM_MULAI_MAPEL' => '07:00:00',
                'JAM_SELESAI_MAPEL' => '08:30:00',
            ]
        );

        DB::table('tr_jadwal')->updateOrInsert(
            ['ID_TR_JADWAL' => 6002],
            [
                'NIP_KARYAWAN' => 'GRU001',
                'KODE_MAPEL' => 'BIG001',
                'ID_KELAS' => 101,
                'HARI_JADWAL' => 'Selasa',
                'TGL_JADWAL' => '2026-04-07 00:00:00',
                'RUANGAN_MAPEL' => 'R-102',
                'JAM_MULAI_MAPEL' => '09:00:00',
                'JAM_SELESAI_MAPEL' => '10:30:00',
            ]
        );

        DB::table('tr_jadwal')->updateOrInsert(
            ['ID_TR_JADWAL' => 6003],
            [
                'NIP_KARYAWAN' => 'GRU001',
                'KODE_MAPEL' => 'MAT001',
                'ID_KELAS' => 101,
                'HARI_JADWAL' => 'Kamis',
                'TGL_JADWAL' => '2026-04-09 00:00:00',
                'RUANGAN_MAPEL' => 'R-101',
                'JAM_MULAI_MAPEL' => '10:45:00',
                'JAM_SELESAI_MAPEL' => '12:15:00',
            ]
        );
    }
}

