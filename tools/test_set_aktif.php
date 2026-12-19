<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
DB::transaction(function () {
    \App\Models\RefTa::query()->update(['IS_CURRENT' => 0]);
    $item = \App\Models\RefTa::find(20243);
    if ($item) {
        $item->IS_CURRENT = 1;
        $item->save();
    }
});
foreach (DB::table('ref_ta')->whereIn('KODE_TA', [20244, 20243])->orderByDesc('KODE_TA')->get() as $row) {
    echo $row->KODE_TA . ' | ' . $row->IS_CURRENT . PHP_EOL;
}
