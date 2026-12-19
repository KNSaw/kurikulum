<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$payload = [
    'mitra_count' => App\Models\MitraPkl::count(),
    'pengajuan_count' => App\Models\PengajuanMitra::count(),
    'pengajuan_rows' => App\Models\PengajuanMitra::with('mitraPkl')
        ->orderBy('ID_PENGAJUAN')
        ->get()
        ->toArray(),
];

echo json_encode($payload, JSON_PRETTY_PRINT);
