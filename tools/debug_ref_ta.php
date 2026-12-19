<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
foreach (DB::table('ref_ta')->orderByDesc('KODE_TA')->get(['KODE_TA','TA','SEMESTER','IS_CURRENT']) as $row) {
    echo $row->KODE_TA . ' | ' . $row->TA . ' | ' . $row->SEMESTER . ' | ' . $row->IS_CURRENT . PHP_EOL;
}
