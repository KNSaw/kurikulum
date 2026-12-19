<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RefTaSeeder::class,
            KurikulumFeatureSeeder::class,
            MstKurikulumDummySeeder::class,
            ProgramKeahlianDummySeeder::class,
            KonsentrasiKeahlianDummySeeder::class,
            AdminKaryawanSeeder::class,
            MstMapelSeeder::class,
            MstKelasSeeder::class,
            SiswaKelasSeeder::class,
            MitraPklSeeder::class,
            PengajuanMitraSeeder::class,
            TrJadwalSeeder::class,
            LessonPlanDummySeeder::class,
            AtpKktpModulAjarSeeder::class,
            DtNilaiSeeder::class,
            PresensiSiswaSeeder::class,
            TrRaporSeeder::class,
        ]);
    }
}
