<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$rows = Illuminate\Support\Facades\DB::table('mst_kriteria_ketuntasan')->orderBy('ID_KKTP')->get(['ID_KKTP','ID_ATP','ID_MODUL_AJAR','INTERVAL_NILAI','DESKRIPSI_INTERVAL']);
foreach ($rows as $row) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE) . PHP_EOL;
}
