<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$db = Illuminate\Support\Facades\DB::class;

$db::table('mitra_pkl')->updateOrInsert(
    ['ID_MITRA_PKL' => 1],
    [
        'NAMA_MITRA_PKL' => 'PT Teknologi Maju',
        'STATUS_MITRA_PKL' => 'Pengajuan',
        'ALAMAT_MITRA_PKL' => 'Jl. Kaliurang No. 12, Yogyakarta',
        'NO_TELP_MITRA_PKL' => '081234567890',
        'JARAK_TEMPAT_PKL' => 5.5,
        'NO_MOU_PKL' => null,
    ]
);

$db::table('mitra_pkl')->updateOrInsert(
    ['ID_MITRA_PKL' => 2],
    [
        'NAMA_MITRA_PKL' => 'CV Media Kreatif',
        'STATUS_MITRA_PKL' => 'Aktif',
        'ALAMAT_MITRA_PKL' => 'Jl. Magelang No. 45, Sleman',
        'NO_TELP_MITRA_PKL' => '081234567891',
        'JARAK_TEMPAT_PKL' => 7.2,
        'NO_MOU_PKL' => 'MOU-PKL-2026-002',
    ]
);

$db::table('mitra_pkl')->updateOrInsert(
    ['ID_MITRA_PKL' => 3],
    [
        'NAMA_MITRA_PKL' => 'Bengkel Komputer Nusantara',
        'STATUS_MITRA_PKL' => 'Tidak Relevan',
        'ALAMAT_MITRA_PKL' => 'Jl. Gejayan No. 7, Yogyakarta',
        'NO_TELP_MITRA_PKL' => '081234567892',
        'JARAK_TEMPAT_PKL' => 4.8,
        'NO_MOU_PKL' => null,
    ]
);

$targetSiswaId = (string) ($db::table('mst_siswa')
    ->where('NISN_SISWA', '9900000002')
    ->value('ID_SISWA_TETAP') ?? 7002);

$db::table('pengajuan_mitra')->updateOrInsert(
    ['ID_PENGAJUAN' => 1],
    [
        'ID_SISWA' => $targetSiswaId,
        'ID_MITRA_PKL' => 1,
        'STATUS_PENGAJUAN' => 'Pengajuan',
        'CATATAN' => 'Saya berminat PKL di bidang frontend development.',
        'created_at' => '2026-05-01 08:00:00',
        'updated_at' => '2026-05-01 08:00:00',
    ]
);

$db::table('pengajuan_mitra')->updateOrInsert(
    ['ID_PENGAJUAN' => 2],
    [
        'ID_SISWA' => $targetSiswaId,
        'ID_MITRA_PKL' => 2,
        'STATUS_PENGAJUAN' => 'Aktif',
        'CATATAN' => 'Pengajuan disetujui oleh koordinator PKL.',
        'created_at' => '2026-04-24 09:30:00',
        'updated_at' => '2026-04-24 09:30:00',
    ]
);

$db::table('pengajuan_mitra')->updateOrInsert(
    ['ID_PENGAJUAN' => 3],
    [
        'ID_SISWA' => $targetSiswaId,
        'ID_MITRA_PKL' => 3,
        'STATUS_PENGAJUAN' => 'Tidak Relevan',
        'CATATAN' => 'Dibatalkan karena kuota mitra sudah penuh.',
        'created_at' => '2026-04-18 10:15:00',
        'updated_at' => '2026-04-18 10:15:00',
    ]
);

echo json_encode([
    'mitra_count' => App\Models\MitraPkl::count(),
    'pengajuan_count' => App\Models\PengajuanMitra::count(),
], JSON_PRETTY_PRINT);
