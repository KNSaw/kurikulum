<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$tables = [
    'presensi_siswa' => 'ID_PRESENSI_SISWA',
    'dt_nilai' => 'ID_DT_NILAI',
    'tr_rapor' => 'ID_TR_RAPOR',
    'tr_lesson_plan' => 'ID_LESSON_PLAN',
];
foreach ($tables as $table => $pk) {
    foreach (DB::select('SHOW COLUMNS FROM ' . $table) as $col) {
        if ($col->Field === $pk) {
            echo $table . ' | ' . $col->Field . ' | ' . ($col->Extra ?? '') . PHP_EOL;
        }
    }
}
