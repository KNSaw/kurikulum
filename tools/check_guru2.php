<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$guru = Illuminate\Support\Facades\DB::table('mst_karyawan')->where('EMAIL_KARYAWAN', 'guru2@test.com')->first();
if (! $guru) {
    echo "NO_GURU\n";
    exit;
}
$ids = Illuminate\Support\Facades\DB::table('guru_mapel')->where('NIP_KARYAWAN', $guru->NIP_KARYAWAN)->pluck('ID_GURU_MAPEL')->toArray();
echo 'NIP=' . $guru->NIP_KARYAWAN . PHP_EOL;
echo 'EMAIL=' . $guru->EMAIL_KARYAWAN . PHP_EOL;
echo 'JABATAN=' . $guru->JABATAN_FUNGSIONAL . PHP_EOL;
echo 'GURU_MAPEL=' . count($ids) . PHP_EOL;
echo 'ATP=' . Illuminate\Support\Facades\DB::table('mst_arah_tujuan_pembelajaran')->whereIn('ID_GURU_MAPEL', $ids)->count() . PHP_EOL;
echo 'KKTP=' . Illuminate\Support\Facades\DB::table('mst_kriteria_ketuntasan')->count() . PHP_EOL;
echo 'MODUL=' . Illuminate\Support\Facades\DB::table('modul_ajar')->count() . PHP_EOL;
