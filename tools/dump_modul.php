<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$rows = Illuminate\Support\Facades\DB::table('modul_ajar')->orderBy('ID_MODUL_AJAR')->get(['ID_MODUL_AJAR','ID_KKTP','KEGIATAN_AWAL','LAMPIRAN_MODUL']);
foreach ($rows as $row) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE) . PHP_EOL;
}
