<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
foreach (['presensi_siswa','dt_nilai','tr_rapor','tr_lesson_plan'] as $table) {
    $row = DB::select('SHOW CREATE TABLE ' . $table)[0] ?? null;
    echo '--- ' . $table . PHP_EOL;
    echo ($row->{'Create Table'} ?? 'N/A') . PHP_EOL;
}
