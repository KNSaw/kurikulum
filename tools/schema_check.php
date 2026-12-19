<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tables = [
    'dt_nilai',
    'siswa_kelas',
    'mst_mapel',
    'guru_mapel',
    'tr_jadwal',
    'mst_siswa',
    'tr_rapor',
];

foreach ($tables as $table) {
    echo "TABLE={$table}" . PHP_EOL;

    foreach (\Illuminate\Support\Facades\DB::select("SHOW COLUMNS FROM {$table}") as $column) {
        echo implode('|', [
            $column->Field,
            $column->Type,
            $column->Null,
            $column->Key,
            $column->Default ?? 'NULL',
        ]) . PHP_EOL;
    }

    echo PHP_EOL;
}
