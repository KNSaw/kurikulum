<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminKaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mst_karyawan')->updateOrInsert(
            ['NIP_KARYAWAN' => 'ADM001'],
            [
                'NAMA_KARYAWAN'      => 'Admin Default',
                'EMAIL_KARYAWAN'     => 'admin@test.com',
                'PASSWORD_KARYAWAN'  => Hash::make('password123'),
                'JABATAN_FUNGSIONAL' => 'waka',
                'IS_DELETE'          => 0,
            ]
        );
    }
}
