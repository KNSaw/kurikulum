<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$payload = [
    'mitra_schema' => Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE mitra_pkl'),
    'pengajuan_schema' => Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE pengajuan_mitra'),
    'mitra_rows' => Illuminate\Support\Facades\DB::table('mitra_pkl')->get(),
    'pengajuan_rows' => Illuminate\Support\Facades\DB::table('pengajuan_mitra')->get(),
];

echo json_encode($payload, JSON_PRETTY_PRINT);
