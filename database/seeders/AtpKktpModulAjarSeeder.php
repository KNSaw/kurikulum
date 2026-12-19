<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AtpKktpModulAjarSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LessonPlanPrerequisiteSeeder::class,
            MstCapaianPembelajaranSeeder::class,
            MstTujuanPembelajaranSeeder::class,
            MstArahTujuanPembelajaranSeeder::class,
            MstKriteriaKetuntasanSeeder::class,
            ModulAjarSeeder::class,
        ]);
    }
}
