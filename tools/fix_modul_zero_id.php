<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
DB::transaction(function () {
    $row = DB::table('modul_ajar')->where('ID_MODUL_AJAR', 0)->first();
    if (! $row) {
        echo "NO_ZERO_ID\n";
        return;
    }
    $nextId = ((int) DB::table('modul_ajar')->where('ID_MODUL_AJAR', '!=', 0)->max('ID_MODUL_AJAR')) + 1;
    DB::table('modul_ajar')->where('ID_MODUL_AJAR', 0)->update(['ID_MODUL_AJAR' => $nextId]);
    echo "UPDATED_ZERO_TO={$nextId}\n";
});
