<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LessonPlanDummySeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LessonPlanPrerequisiteSeeder::class,
            MstCapaianPembelajaranSeeder::class,
            MstTujuanPembelajaranSeeder::class,
            MstArahTujuanPembelajaranSeeder::class,
            TrLessonPlanSeeder::class,
        ]);
    }
}
