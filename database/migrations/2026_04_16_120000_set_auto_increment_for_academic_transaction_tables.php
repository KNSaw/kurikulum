<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE presensi_siswa MODIFY ID_PRESENSI_SISWA INT(11) NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE dt_nilai MODIFY ID_DT_NILAI INT(11) NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE tr_rapor MODIFY ID_TR_RAPOR INT(11) NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE tr_lesson_plan MODIFY ID_LESSON_PLAN INT(11) NOT NULL AUTO_INCREMENT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE presensi_siswa MODIFY ID_PRESENSI_SISWA INT(11) NOT NULL');
        DB::statement('ALTER TABLE dt_nilai MODIFY ID_DT_NILAI INT(11) NOT NULL');
        DB::statement('ALTER TABLE tr_rapor MODIFY ID_TR_RAPOR INT(11) NOT NULL');
        DB::statement('ALTER TABLE tr_lesson_plan MODIFY ID_LESSON_PLAN INT(11) NOT NULL');
    }
};
