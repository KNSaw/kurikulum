<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
DB::transaction(function () {
    $row = DB::table('mst_kriteria_ketuntasan')->where('ID_KKTP', 0)->first();
    if (! $row) {
        echo "NO_ZERO_ID\n";
        return;
    }
    $nextId = ((int) DB::table('mst_kriteria_ketuntasan')->where('ID_KKTP', '!=', 0)->max('ID_KKTP')) + 1;
    DB::table('mst_kriteria_ketuntasan')->where('ID_KKTP', 0)->update(['ID_KKTP' => $nextId]);
    echo "UPDATED_ZERO_TO={$nextId}\n";
});
