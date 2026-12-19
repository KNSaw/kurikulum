<?php
use App\Http\Controllers\RaporController;
use App\Http\Controllers\ControllerGuruMapel;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ATPController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CapaianPembelajaranController;
use App\Http\Controllers\ControllerPKL;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardSiswaController;
use App\Http\Controllers\DataSiswaController;
use App\Http\Controllers\DashboardWakaKurikulumController;
use App\Http\Controllers\DtNilaiController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KktpController;
use App\Http\Controllers\KonsentrasiKeahlianController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\LessonPlanMingguanController;
use App\Http\Controllers\MasterPresensiController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MitraPklController;
use App\Http\Controllers\ModulAjarController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PengajuanMitraController;
use App\Http\Controllers\PresensiSiswaController;
use App\Http\Controllers\ProgramKeahlianController;
use App\Http\Controllers\RoleAccessController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\SemesterTahunAjaranController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\TPController;
use App\Http\Controllers\TrRaporController;
use App\Models\MstSiswa;
use App\Http\Controllers\AttendanceRiskController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProtaProsemController;
use App\Http\Controllers\PlottingGuruController;
use App\Http\Controllers\PenempatanSiswaController;
use App\Http\Controllers\DashboardKepsekController;

Route::get('/test', function () {
    return response()->json(['message' => 'API jalan']);
});

Route::get('/test-db', function () {
    return MstSiswa::first();
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::middleware(['auth:sanctum', 'role:admin,waka'])->group(function () {
    Route::post('/register/karyawan', [AuthController::class, 'registerKaryawan']);
    Route::post('/register/siswa', [AuthController::class, 'registerSiswa']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/profile/password', [AuthController::class, 'updatePassword']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth:sanctum', 'role:guru,wali_kelas'])->prefix('presensi')->group(function () {
    Route::get('/kelas-options', [PresensiSiswaController::class, 'kelasOptions']);
    Route::get('/mapel-options', [PresensiSiswaController::class, 'mapelOptions']);
    Route::get('/jadwal-options', [PresensiSiswaController::class, 'jadwalOptions']);
    Route::get('/', [PresensiSiswaController::class, 'index']);
    Route::get('/summary', [PresensiSiswaController::class, 'summary']);
    Route::get('/rekap', [PresensiSiswaController::class, 'rekap']);
    Route::get('/cari-status-siswa', [PresensiSiswaController::class, 'cariStatusSiswa']);
    Route::post('/generate-mingguan', [PresensiSiswaController::class, 'generateMingguan']);
    Route::post('/bulk', [PresensiSiswaController::class, 'storeBulk']);
    Route::put('/{id}', [PresensiSiswaController::class, 'update']);
});

Route::middleware(['auth:sanctum', 'role:siswa,ortu'])->prefix('presensi')->group(function () {
    Route::get('/rekap-global-siswa', [PresensiSiswaController::class, 'rekapGlobalSiswa']);
    Route::get('/detail-per-mapel', [PresensiSiswaController::class, 'detailPerMapel']);
});

Route::middleware(['auth:sanctum', 'role:waka,wali_kelas'])->prefix('presensi')->group(function () {
    Route::get('/rekap-kelas-semester', [PresensiSiswaController::class, 'rekapKelasSemester']);
    Route::get('/rekap-kelas-semester/export', [PresensiSiswaController::class, 'exportRekapKelasSemester']);
    
});
Route::middleware(['auth:sanctum', 'role:waka,wali_kelas'])->prefix('rapor')->group(function () {
    Route::put('/{id}/deskripsi-cp', [TrRaporController::class, 'updateDeskripsiCP']);
});
/*
|--------------------------------------------------------------------------
| Role-based Access Test
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:waka'])->get('/waka-only', [RoleAccessController::class, 'waka']);
Route::middleware(['auth:sanctum', 'role:guru'])->get('/guru-only', [RoleAccessController::class, 'guru']);
Route::middleware(['auth:sanctum', 'role:wali_kelas'])->get('/wali-kelas-only', [RoleAccessController::class, 'waliKelas']);
Route::middleware(['auth:sanctum', 'role:kepsek'])->get('/kepsek-only', [RoleAccessController::class, 'kepsek']);
Route::middleware(['auth:sanctum', 'role:koordinator_pkl'])->get('/koordinator-pkl-only', [RoleAccessController::class, 'koordinatorPkl']);
Route::middleware(['auth:sanctum', 'role:siswa'])->get('/siswa-only', [RoleAccessController::class, 'siswa']);
Route::middleware(['auth:sanctum', 'role:ortu'])->get('/ortu-only', [RoleAccessController::class, 'ortu']);

/*
|--------------------------------------------------------------------------
| PKL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:koordinator_pkl'])
    ->get('/pkl/format-laporan', [ControllerPKL::class, 'downloadFormatLaporan']);

Route::middleware(['auth:sanctum', 'role:koordinator_pkl,siswa,ortu'])->prefix('pkl')->group(function () {
    Route::get('/search', [ControllerPKL::class, 'searchPKL']);
    Route::get('/{id}', [ControllerPKL::class, 'show'])->whereNumber('id');
    Route::put('/{id}/nilai', [ControllerPKL::class, 'inputNilaiAkhir'])->whereNumber('id');
    Route::post('/{id}/upload-laporan', [ControllerPKL::class, 'uploadLaporan'])->whereNumber('id');
    Route::put('/{id}/acc-pembimbing', [ControllerPKL::class, 'accPembimbing'])->whereNumber('id');
    Route::put('/verifikasi-pengajuan/{id}', [PengajuanMitraController::class, 'verifikasi'])->whereNumber('id');
    Route::get('/{id}/download-format', [ControllerPKL::class, 'downloadFormatPenilaian'])->whereNumber('id');
});

Route::middleware(['auth:sanctum', 'role:koordinator_pkl'])->prefix('pkl')->group(function () {
    Route::get('/pembimbing/{kode_ta}', [ControllerPKL::class, 'getPembimbingByTA']);
    Route::post('/{id}/assign', [ControllerPKL::class, 'assignPembimbing'])->whereNumber('id');
    Route::put('/{id}/reassign', [ControllerPKL::class, 'updatePembimbing'])->whereNumber('id');
    Route::put('/{id}/remove-pembimbing', [ControllerPKL::class, 'removePembimbing'])->whereNumber('id');
    Route::put('/{id}/cancel', [ControllerPKL::class, 'cancelPKL'])->whereNumber('id');
    Route::post('/plotting', [ControllerPKL::class, 'storePlotting']);
    Route::put('/{id}', [ControllerPKL::class, 'updatePlotting'])->whereNumber('id');
});

Route::middleware(['auth:sanctum', 'role:koordinator_pkl,siswa'])->prefix('mitra-pkl')->group(function () {
    Route::get('/search', [MitraPklController::class, 'search']);
    Route::get('/', [MitraPklController::class, 'index']);
    Route::get('/{id}', [MitraPklController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'role:koordinator_pkl'])->prefix('mitra-pkl')->group(function () {
    Route::post('/', [MitraPklController::class, 'store']);
    Route::put('/{id}', [MitraPklController::class, 'update']);
    Route::patch('/{id}', [MitraPklController::class, 'update']);
    Route::delete('/{id}', [MitraPklController::class, 'destroy']);
    Route::post('/{id}/delete', [MitraPklController::class, 'destroy']);
});

Route::middleware(['auth:sanctum'])->prefix('pengajuan-mitra')->name('pengajuan-mitra.')->group(function () {
    Route::middleware('role:siswa')->group(function () {
    Route::get('/', [PengajuanMitraController::class, 'index'])->name('index');
    Route::get('/search', [PengajuanMitraController::class, 'search'])->name('search');
    Route::post('/', [PengajuanMitraController::class, 'store'])->name('store');
    Route::put('/{id}', [PengajuanMitraController::class, 'update'])->name('update');
    Route::patch('/{id}/cancel', [PengajuanMitraController::class, 'cancel'])->name('cancel');
    });

    Route::middleware('role:koordinator_pkl')->group(function () {
        Route::put('/{id}/verifikasi', [PengajuanMitraController::class, 'verifikasiPengajuan']);
    });
});

Route::middleware(['auth:sanctum', 'role:admin,waka'])->prefix('role-users')->group(function () {
    Route::get('/roles', [RoleManagementController::class, 'roleOptions']);
    Route::get('/', [RoleManagementController::class, 'index']);
    Route::get('/{userType}/{userKey}', [RoleManagementController::class, 'show']);
    Route::put('/{userType}/{userKey}', [RoleManagementController::class, 'update']);
});

Route::middleware(['auth:sanctum', 'role:admin,waka'])->prefix('guru-mapel')->group(function () {
    Route::get('/guru-mapel', [ControllerGuruMapel::class, 'index']);
    Route::get('/guru-mapel/{nip}', [ControllerGuruMapel::class, 'show']);
    Route::post('/guru-mapel/{nip}/assign', [ControllerGuruMapel::class, 'assignMapel']);
    Route::delete('/guru-mapel/{nip}/remove', [ControllerGuruMapel::class, 'removeMapel']);
});

/*
|--------------------------------------------------------------------------
| Jadwal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:waka'])->prefix('waka/jadwal')->group(function () {
    Route::post('/generate', [JadwalController::class, 'generate']);
    Route::post('/auto-resolve', [JadwalController::class, 'autoResolve']);
    Route::post('/force-place', [JadwalController::class, 'forcePlace']);
    Route::get('/kelas/grouped', [JadwalController::class, 'jadwalByKelasGrouped']);
    Route::post('/preview-conflict', [JadwalController::class, 'previewConflict']);
    Route::get('/tahun-ajaran/aktif', [JadwalController::class, 'tahunAjaranAktif']);
    Route::get('/kelas', [JadwalController::class, 'kelasByTahunAjaran']);
    Route::get('/mapel-by-kelas', [JadwalController::class, 'mapelByKelas']);
    Route::post('/', [JadwalController::class, 'store']);
    Route::get('/', [JadwalController::class, 'index']);
    Route::put('/{id}', [JadwalController::class, 'update']);
    Route::delete('/{id}', [JadwalController::class, 'destroy']);
    Route::get('/{id}', [JadwalController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'role:guru'])->prefix('guru/jadwal')->group(function () {
    Route::get('/', [JadwalController::class, 'jadwalGuru']);
    Route::get('/hari', [JadwalController::class, 'jadwalGuruByHari']);
    Route::get('/kelas/grouped', [JadwalController::class, 'jadwalByKelasGrouped']);
    Route::get('/mapel-by-kelas', [JadwalController::class, 'mapelByKelas']);
    Route::get('/tahun-ajaran/aktif', [JadwalController::class, 'tahunAjaranAktif']);
});

Route::middleware(['auth:sanctum', 'role:siswa'])->prefix('siswa/jadwal')->group(function () {
    Route::get('/tahun-ajaran/aktif', [JadwalController::class, 'tahunAjaranAktif']);
    Route::get('/', [JadwalController::class, 'jadwalSiswa']);
    Route::get('/hari', [JadwalController::class, 'jadwalSiswaByHari']);
    Route::get('/kelas/grouped', [JadwalController::class, 'jadwalByKelasGrouped']);
    Route::get('/mapel-by-kelas', [JadwalController::class, 'mapelByKelas']);
});

Route::middleware(['auth:sanctum', 'role:koordinator_pkl,ortu,kepsek,wali_kelas'])->prefix('jadwal')->group(function () {
    Route::get('/', [JadwalController::class, 'index']);
    Route::get('/{id}', [JadwalController::class, 'show']);
    Route::get('/kelas/grouped', [JadwalController::class, 'jadwalByKelasGrouped']);
    Route::get('/tahun-ajaran/aktif', [JadwalController::class, 'tahunAjaranAktif']);
    Route::get('/mapel-by-kelas', [JadwalController::class, 'mapelByKelas']);
});

/*
|--------------------------------------------------------------------------
| Damai Features
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::middleware('role:guru')->get('/dashboard/guru-mapel', [DashboardController::class, 'guruMapel']);
    Route::middleware('role:wali_kelas')->get('/dashboard/wali-kelas', [DashboardController::class, 'waliKelas']);
    Route::middleware('role:koordinator_pkl')->get('/dashboard/pkl', [DashboardController::class, 'pkl']);

    Route::middleware('role:guru,wali_kelas')->prefix('nilai')->group(function () {
        Route::get('/', [DtNilaiController::class, 'index']);
        Route::get('/kelas-options', [DtNilaiController::class, 'kelasOptions']);
        Route::get('/siswa-options', [DtNilaiController::class, 'siswaOptions']);
        Route::get('/summary', [DtNilaiController::class, 'summary']);
        Route::post('/', [DtNilaiController::class, 'store']);
        Route::post('/hitung-nilai-akhir', [DtNilaiController::class, 'hitungNilaiAkhir']);
        Route::put('/{id}', [DtNilaiController::class, 'update']);
        Route::delete('/{id}', [DtNilaiController::class, 'destroy']);
    });

    Route::middleware('role:guru,wali_kelas')->prefix('nilai')->group(function () {
        Route::get('/rekap-kelas-semester', [DtNilaiController::class, 'rekapKelasSemester']);
    });

    Route::middleware('role:guru,wali_kelas')->prefix('rapor')->group(function () {
        Route::get('/', [TrRaporController::class, 'index']);
        Route::post('/kalkulasi', [TrRaporController::class, 'kalkulasi']);
        Route::put('/{id}/catatan', [TrRaporController::class, 'updateCatatan'])->whereNumber('id');
        Route::put('/{id}/finalisasi', [TrRaporController::class, 'finalisasi'])->whereNumber('id');
        Route::put('/{id}/reset', [TrRaporController::class, 'resetFinalisasi'])->whereNumber('id');
        Route::get('/{id}/cetak', [TrRaporController::class, 'cetak'])->whereNumber('id');
    });

    Route::middleware('role:guru,wali_kelas')->prefix('rapor')->group(function () {
        Route::get('/kelas-semester', [TrRaporController::class, 'rekapKelasSemester']);
        Route::get('/kelas-semester/cetak', [TrRaporController::class, 'cetakKelasSemester']);
    });

    Route::middleware('role:wali_kelas,admin')->prefix('rekap-nilai')->group(function () {
        Route::get('/leger', [App\Http\Controllers\Api\RekapNilaiController::class, 'getLeger']);
        Route::get('/export-excel', [App\Http\Controllers\Api\RekapNilaiController::class, 'exportExcel']);
    });

    Route::middleware('role:siswa')->get('/dashboard/siswa', [DashboardSiswaController::class, 'index']);
    Route::middleware('role:siswa')->prefix('presensi/siswa')->group(function () {
        Route::get('/rekap-global', [PresensiSiswaController::class, 'rekapGlobalCurrentSiswa']);
        Route::get('/detail-per-mapel', [PresensiSiswaController::class, 'detailPerMapelCurrentSiswa']);
    });
});

Route::middleware(['auth:sanctum', 'role:waka'])->prefix('data-siswa')->group(function () {
    Route::get('/', [DataSiswaController::class, 'index']);
    Route::get('/{id}', [DataSiswaController::class, 'show']);
    Route::post('/', [DataSiswaController::class, 'store']);
    Route::put('/{id}/pindah-kelas', [DataSiswaController::class, 'pindahKelas']);
    Route::delete('/{id}', [DataSiswaController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:guru,waka'])->prefix('data-siswa')->group(function () {
    Route::get('/meta/kelas', [DataSiswaController::class, 'kelasOptions']);
    Route::get('/meta/siswa', [DataSiswaController::class, 'siswaOptions']);
});

Route::middleware(['auth:sanctum', 'role:guru'])->prefix('master')->group(function () {
    Route::get('/kelas-options', [MasterPresensiController::class, 'kelasOptions']);
    Route::get('/mapel-options', [MasterPresensiController::class, 'mapelOptions']);
    Route::get('/jadwal-options', [MasterPresensiController::class, 'jadwalOptions']);
});

/*
|--------------------------------------------------------------------------
| Fitur Penempatan Siswa
|--------------------------------------------------------------------------
*/
Route::prefix('penempatan-siswa')->group(function () {
    Route::get('/', [PenempatanSiswaController::class, 'index_penempatan']);
    Route::get('/options', [PenempatanSiswaController::class, 'index']);
    Route::post('/', [PenempatanSiswaController::class, 'store']);
    Route::get('/{id}', [PenempatanSiswaController::class, 'edit_penempatan']);
    Route::put('/{id}', [PenempatanSiswaController::class, 'update_penempatan']);
    Route::delete('/', [PenempatanSiswaController::class, 'delete']);
});

Route::get('/master/kelas-options', [MasterPresensiController::class, 'kelasOptions']);
Route::get('/master/mapel-options', [MasterPresensiController::class, 'mapelOptions']);
Route::get('/master/jadwal-options', [MasterPresensiController::class, 'jadwalOptions']);

Route::prefix('attendance-risk')->group(function () {
    Route::get('/', [AttendanceRiskController::class, 'index']);
    Route::get('/rekap-kelas', [AttendanceRiskController::class, 'rekapKelas']);
});

Route::post(
    '/cp/generate',
    [CapaianPembelajaranController::class, 'generateDescription']
);

Route::middleware(['auth:sanctum', 'role:waka'])->prefix('program-keahlian')->group(function () {
    Route::get('/', [ProgramKeahlianController::class, 'index']);
    Route::get('/kurikulum-options', [ProgramKeahlianController::class, 'kurikulumOptions']);
    Route::get('/{id}', [ProgramKeahlianController::class, 'show']);
    Route::post('/', [ProgramKeahlianController::class, 'store']);
    Route::put('/{id}', [ProgramKeahlianController::class, 'update']);
    Route::post('/{id}/delete', [ProgramKeahlianController::class, 'softDelete']);
});

Route::middleware(['auth:sanctum', 'role:waka'])->prefix('konsentrasi-keahlian')->group(function () {
    Route::get('/', [KonsentrasiKeahlianController::class, 'index']);
    Route::get('/{id}', [KonsentrasiKeahlianController::class, 'show']);
    Route::post('/', [KonsentrasiKeahlianController::class, 'store']);
    Route::put('/{id}', [KonsentrasiKeahlianController::class, 'update']);
    Route::post('/{id}/delete', [KonsentrasiKeahlianController::class, 'softDelete']);
});

Route::middleware(['auth:sanctum', 'role:guru,waka,wali_kelas'])->prefix('tujuan-pembelajaran')->group(function () {
    Route::get('/', [TPController::class, 'index']);
    Route::get('/search', [TPController::class, 'search']);
    Route::get('/download', [TPController::class, 'download']);
    Route::post('/', [TPController::class, 'store']);
    Route::put('/{id}', [TPController::class, 'update']);
    Route::delete('/{id}', [TPController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:waka'])->prefix('waka-kurikulum')->group(function () {
    Route::get('/dashboard', [DashboardWakaKurikulumController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'role:waka'])->prefix('kurikulum')->group(function () {
    Route::get('/', [KurikulumController::class, 'index']);
    Route::get('/options', [KurikulumController::class, 'options']);
    Route::post('/', [KurikulumController::class, 'store']);
    Route::get('/export', [KurikulumController::class, 'export']);
    Route::get('/{id}', [KurikulumController::class, 'show']);
    Route::put('/{id}', [KurikulumController::class, 'update']);
    Route::delete('/{id}', [KurikulumController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:waka,guru,wali_kelas,admin,kepsek,koordinator_pkl'])->prefix('semester-tahun-ajaran')->group(function () {
    Route::get('/', [SemesterTahunAjaranController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'role:waka'])->prefix('semester-tahun-ajaran')->group(function () {
    Route::post('/', [SemesterTahunAjaranController::class, 'store']);
    Route::match(['put', 'patch', 'post'], '/{id}/aktif', [SemesterTahunAjaranController::class, 'setAktif']);
    Route::delete('/{id}', [SemesterTahunAjaranController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:guru,wali_kelas'])->prefix('lesson-plan-mingguan')->group(function () {
    Route::get('/atp-options', [LessonPlanMingguanController::class, 'atpOptions']);
    Route::get('/kelas-options', [LessonPlanMingguanController::class, 'kelasOptions']);
    Route::get('/validator-options', [LessonPlanMingguanController::class, 'validatorOptions']);
    Route::get('/', [LessonPlanMingguanController::class, 'index']);
    Route::post('/', [LessonPlanMingguanController::class, 'store']);
    Route::put('/{id}', [LessonPlanMingguanController::class, 'update']);
    Route::delete('/{id}', [LessonPlanMingguanController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:guru,waka,kepsek,wali_kelas'])->prefix('lesson-plan-mingguan')->group(function () {
    Route::get('/notifications', [LessonPlanMingguanController::class, 'notifications']);
});

Route::middleware(['auth:sanctum', 'role:kepsek'])->prefix('lesson-plan-mingguan')->group(function () {
    Route::get('/kepsek', [LessonPlanMingguanController::class, 'kepsekIndex']);
    Route::patch('/{id}/validate', [LessonPlanMingguanController::class, 'validateLessonPlan']);
    Route::get('/rekap-pdf', [LessonPlanMingguanController::class, 'rekapPdf']);
});

Route::middleware(['auth:sanctum', 'role:siswa'])->prefix('lesson-plan-mingguan')->group(function () {
    Route::get('/siswa', [LessonPlanMingguanController::class, 'siswaIndex']);
});

Route::middleware(['auth:sanctum', 'role:guru,wali_kelas'])->prefix('modul-ajar')->group(function () {
    Route::get('/export', [ModulAjarController::class, 'exportExcel']);
    Route::get('/download', [ModulAjarController::class, 'download']);
    Route::get('/', [ModulAjarController::class, 'index']);
    Route::post('/', [ModulAjarController::class, 'store']);
    Route::put('/{id}', [ModulAjarController::class, 'update']);
    Route::delete('/{id}', [ModulAjarController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:guru,wali_kelas'])->prefix('atp')->group(function () {
    Route::get('/', [ATPController::class, 'index']);
    Route::get('/download', [ATPController::class, 'download']);
    Route::post('/', [ATPController::class, 'store']);
    Route::put('/{id}', [ATPController::class, 'update']);
    Route::delete('/{id}', [ATPController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:guru,wali_kelas'])->prefix('kktp')->group(function () {
    Route::get('/export', [KktpController::class, 'exportExcel']);
    Route::get('/download', [KktpController::class, 'download']);
    Route::get('/', [KktpController::class, 'index']);
    Route::post('/', [KktpController::class, 'store']);
    Route::put('/{id}', [KktpController::class, 'update']);
    Route::delete('/{id}', [KktpController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:guru,waka,wali_kelas'])->group(function () {
    Route::prefix('mata-pelajaran')->group(function () {
        Route::get('/', [MataPelajaranController::class, 'index']);
        Route::get('/search', [MataPelajaranController::class, 'search']);
        Route::get('/{kode_mapel}', [MataPelajaranController::class, 'show']);
    });

    Route::prefix('kelas')->group(function () {
        Route::get('/', [KelasController::class, 'index']);
        Route::get('/search', [KelasController::class, 'search']);
        Route::get('/{id_kelas}', [KelasController::class, 'show']);
    });

    Route::prefix('capaian-pembelajaran')->group(function () {
        Route::get('/', [CapaianPembelajaranController::class, 'index']);
        Route::get('/search', [CapaianPembelajaranController::class, 'search']);
        Route::get('/download', [CapaianPembelajaranController::class, 'download']);
        Route::get('/{id_cap_pemb}', [CapaianPembelajaranController::class, 'show']);
    });
});

Route::middleware(['auth:sanctum', 'role:waka'])->group(function () {
    Route::prefix('mata-pelajaran')->group(function () {
        Route::post('/', [MataPelajaranController::class, 'store']);
        Route::put('/{kode_mapel}', [MataPelajaranController::class, 'update']);
        Route::delete('/{kode_mapel}', [MataPelajaranController::class, 'destroy']);
    });

    Route::prefix('kelas')->group(function () {
        Route::post('/', [KelasController::class, 'store']);
        Route::put('/{id_kelas}', [KelasController::class, 'update']);
        Route::delete('/{id_kelas}', [KelasController::class, 'destroy']);
    });
});

Route::middleware(['auth:sanctum', 'role:guru,waka,wali_kelas'])->prefix('capaian-pembelajaran')->group(function () {
    Route::post('/', [CapaianPembelajaranController::class, 'store']);
    Route::put('/{id_cap_pemb}', [CapaianPembelajaranController::class, 'update']);
    Route::delete('/{id_cap_pemb}', [CapaianPembelajaranController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Referensi Tahun Ajaran
| FIX: GET bisa diakses semua role yang login, CUD hanya waka
|--------------------------------------------------------------------------
*/
// GET — semua role yang sudah login bisa akses (untuk dropdown)
Route::middleware('auth:sanctum')->prefix('ref-ta')->group(function () {
    Route::get('/', [TahunAjaranController::class, 'index']);
    Route::get('/options', [TahunAjaranController::class, 'index']);
    Route::get('/current', [TahunAjaranController::class, 'index']);
});

// CUD — hanya waka
Route::middleware(['auth:sanctum', 'role:waka'])->prefix('referensi/tahun-ajaran')->group(function () {
    Route::get('/', [TahunAjaranController::class, 'index']);
    Route::post('/', [TahunAjaranController::class, 'store']);
    Route::put('/{kodeTa}', [TahunAjaranController::class, 'update']);
    Route::patch('/{kodeTa}/activate', [TahunAjaranController::class, 'activate']);
    Route::delete('/{kodeTa}', [TahunAjaranController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Prota Prosem
| FIX: static routes di atas dynamic routes agar tidak konflik
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:guru,wali_kelas'])->prefix('prota-prosem')->group(function () {
    // Static routes — HARUS di atas agar tidak tertangkap /{id}
    Route::get('/options', [ProtaProsemController::class, 'options']);
    Route::get('/search', [ProtaProsemController::class, 'search']);
    Route::get('/export-all', [ProtaProsemController::class, 'exportAll']);
    Route::get('/export/{kodeMapel}/check', [ProtaProsemController::class, 'checkExportReady']);
    Route::get('/export/{kodeMapel}', [ProtaProsemController::class, 'export']);

    // Dynamic routes — di bawah
    Route::get('/', [ProtaProsemController::class, 'index']);
    Route::post('/', [ProtaProsemController::class, 'store']);
    Route::put('/{id}', [ProtaProsemController::class, 'update']);
    Route::delete('/{id}', [ProtaProsemController::class, 'destroy']);
});
/*
|--------------------------------------------------------------------------
| Plotting Guru (Guru Mapel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:waka'])->prefix('guru-mapel')->group(function () {
    Route::get('/search', [PlottingGuruController::class, 'search']);
    Route::get('/', [PlottingGuruController::class, 'index']);
    Route::post('/', [PlottingGuruController::class, 'store']);
    Route::put('/{id}', [PlottingGuruController::class, 'update']);
    Route::delete('/{id}', [PlottingGuruController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Dashboard Kepala Sekolah
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:kepsek'])->prefix('dashboard-kepsek')->group(function () {
    Route::get('/', [DashboardKepsekController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| Notification Features
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::middleware('role:siswa')->get('/dashboard-siswa', [DashboardSiswaController::class, 'index']);

    Route::get('/guru-list', function () {
        $guru = \App\Models\Karyawan::where('IS_DELETE', 0)
            ->where('JABATAN_FUNGSIONAL', 'Guru Mapel')
            ->select('NIP_KARYAWAN as value', 'NAMA_KARYAWAN as label')
            ->get();
        return response()->json(['status' => 'success', 'data' => $guru]);
    });
});
