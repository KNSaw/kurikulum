<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$tables = ['mst_kurikulum', 'ref_program_keahlian', 'ref_konsentrasi_keahlian'];
foreach ($tables as $table) {
    echo $table . ': ' . DB::table($table)->count() . PHP_EOL;
}
echo '--- PROGRAM ---' . PHP_EOL;
foreach (DB::table('ref_program_keahlian')->orderBy('ID_PROG_KEAHLIAN')->get() as $row) {
    echo $row->ID_PROG_KEAHLIAN . ' | ' . $row->ID_KURIKULUM . ' | ' . $row->NAMA_PROG_KEAHLIAN . PHP_EOL;
}
echo '--- KONSENTRASI ---' . PHP_EOL;
foreach (DB::table('ref_konsentrasi_keahlian')->orderBy('ID_KONSENTRASI_KEAHLIAN')->get() as $row) {
    echo $row->ID_KONSENTRASI_KEAHLIAN . ' | ' . $row->ID_PROG_KEAHLIAN . ' | ' . $row->NAMA_KONSENTRASI_KEAHLIAN . PHP_EOL;
}
