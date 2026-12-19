<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\MstSiswa;
use App\Models\DtNilai;
use App\Models\ModulAjar;
use App\Models\MstArahTujuanPembelajaran;
use App\Models\MstKriteriaKetuntasan;
use App\Models\MstMapel;
use App\Models\MstProtaProsem;
use App\Models\PklSiswa;
use App\Models\PresensiSiswa;
use App\Models\TrJadwal;
use App\Models\TrLessonPlan;
use App\Models\TrRapor;
use App\Support\ResolvesUserContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    use ResolvesUserContext;

    private function pklStatusColumn(): string
    {
        return Schema::hasColumn('pkl_siswa', 'STATUS_PKL_SISWA') ? 'STATUS_PKL_SISWA' : 'STATUS_PKL';
    }

    private function whereActive($query, string $column): void
    {
        $query->where(function ($innerQuery) use ($column) {
            $innerQuery->whereNull($column)->orWhere($column, 0);
        });
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $role = $this->getRole($user);

        if ($user instanceof Karyawan) {
            return $this->buildKaryawanDashboard($user, $role);
        }

        if ($user instanceof MstSiswa) {
            return $this->buildSiswaDashboard($user, $role);
        }

        return $this->buildGlobalDashboard($user, $role);
    }

    private function buildGlobalDashboard($user, string $role)
    {
        $today = now()->toDateString();
        $jadwalHariIni = TrJadwal::with(['mapel', 'kelas', 'guru'])
            ->whereDate('TGL_JADWAL', $today)
            ->orderBy('JAM_MULAI_MAPEL')
            ->limit(8)
            ->get();

        return response()->json([
            'nama_guru' => $this->resolveDisplayName($user),
            'role' => $role,
            'summary_cards' => [
                'mapel_aktif' => MstMapel::where(fn ($q) => $q->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0))->count(),
                'jadwal_hari_ini' => $jadwalHariIni->count(),
                'tugas_prioritas' => TrLessonPlan::where('STATUS_LESSON_PLAN', 'Diajukan')->count(),
            ],
            'administrasi' => $this->defaultAdministrasi(),
            'aktivitas_hari_ini' => $jadwalHariIni->map(function (TrJadwal $item) {
                return [
                    'mapel' => optional($item->mapel)->NAMA_MAPEL ?? $item->KODE_MAPEL,
                    'kelas' => optional($item->kelas)->KODE_KELAS ?? '-',
                    'guru' => optional($item->guru)->NAMA_KARYAWAN ?? '-',
                    'jam' => substr((string) $item->JAM_MULAI_MAPEL, 0, 5) . ' - ' . substr((string) $item->JAM_SELESAI_MAPEL, 0, 5),
                ];
            })->values(),
            'progress_rapor' => $this->defaultProgressRapor(),
        ]);
    }

    public function guruMapel(Request $request)
    {
        try {
            /** @var Karyawan|null $user */
            $user = $request->user();
            if (! $user instanceof Karyawan) {
                return response()->json([
                    'message' => 'User tidak valid',
                    'data' => [
                        'summary_cards' => [
                            'kelas_diampu' => 0,
                            'jumlah_siswa' => 0,
                            'rata_nilai' => 0,
                            'persentase_hadir' => 0,
                        ],
                        'kelas_mapel' => [],
                        'ringkasan_siswa' => [],
                    ],
                ], 401);
            }

            $jadwalGuru = DB::table('tr_jadwal as tj')
                ->join('guru_mapel as gm', function ($join) use ($user) {
                    $join->on('gm.KODE_MAPEL', '=', 'tj.KODE_MAPEL')
                        ->where('gm.NIP_KARYAWAN', '=', $user->NIP_KARYAWAN);
                })
                ->leftJoin('mst_kelas as mk', 'mk.ID_KELAS', '=', 'tj.ID_KELAS')
                ->leftJoin('mst_mapel as mm', 'mm.KODE_MAPEL', '=', 'tj.KODE_MAPEL')
                ->where('tj.NIP_KARYAWAN', $user->NIP_KARYAWAN)
                ->whereNotNull('tj.ID_KELAS')
                ->whereNotNull('tj.KODE_MAPEL')
                ->where(fn ($query) => $this->whereActive($query, 'mk.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'mm.IS_DELETE'))
                ->select(
                    'tj.ID_TR_JADWAL',
                    'tj.ID_KELAS',
                    'tj.KODE_MAPEL',
                    'mk.KODE_KELAS',
                    'mm.NAMA_MAPEL'
                )
                ->get();

            if ($jadwalGuru->isEmpty()) {
                return response()->json([
                    'message' => 'Data dashboard guru mapel berhasil diambil',
                    'data' => [
                        'summary_cards' => [
                            'kelas_diampu' => 0,
                            'jumlah_siswa' => 0,
                            'rata_nilai' => 0,
                            'persentase_hadir' => 0,
                        ],
                        'kelas_mapel' => [],
                        'ringkasan_siswa' => [],
                    ],
                ]);
            }

            $pairs = $jadwalGuru
                ->map(fn ($row) => $row->ID_KELAS . '|' . $row->KODE_MAPEL)
                ->unique()
                ->values();

            $kelasIds = $jadwalGuru->pluck('ID_KELAS')->unique()->values();
            $mapelCodes = $jadwalGuru->pluck('KODE_MAPEL')->unique()->values();
            $jadwalIds = $jadwalGuru->pluck('ID_TR_JADWAL')->unique()->values();

            $jumlahSiswaPerKelas = DB::table('siswa_kelas')
                ->join('mst_kelas as mk', 'mk.ID_KELAS', '=', 'siswa_kelas.ID_KELAS')
                ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'siswa_kelas.ID_SISWA_TETAP')
                ->whereIn('siswa_kelas.ID_KELAS', $kelasIds)
                ->where(fn ($query) => $this->whereActive($query, 'mk.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                ->select('siswa_kelas.ID_KELAS', DB::raw('COUNT(*) as jumlah_siswa'))
                ->groupBy('siswa_kelas.ID_KELAS')
                ->pluck('jumlah_siswa', 'siswa_kelas.ID_KELAS');

            $nilaiPerPair = DB::table('dt_nilai as dn')
                ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'dn.ID_SISWA_KELAS')
                ->join('mst_kelas as mk', 'mk.ID_KELAS', '=', 'sk.ID_KELAS')
                ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
                ->join('mst_mapel as mm', 'mm.KODE_MAPEL', '=', 'dn.KODE_MAPEL')
                ->whereIn('sk.ID_KELAS', $kelasIds)
                ->whereIn('dn.KODE_MAPEL', $mapelCodes)
                ->where(fn ($query) => $this->whereActive($query, 'mk.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'mm.IS_DELETE'))
                ->where(function ($query) {
                    $query->whereNull('dn.JENIS_NILAI')
                        ->orWhere('dn.JENIS_NILAI', 'Nilai Akhir');
                })
                ->select(
                    'sk.ID_KELAS',
                    'dn.KODE_MAPEL',
                    DB::raw('AVG(dn.NILAI_KOMPONEN) as rata_nilai')
                )
                ->groupBy('sk.ID_KELAS', 'dn.KODE_MAPEL')
                ->get()
                ->keyBy(fn ($row) => $row->ID_KELAS . '|' . $row->KODE_MAPEL);

            $presensiPerPair = DB::table('presensi_siswa as ps')
                ->join('tr_jadwal as tj', 'tj.ID_TR_JADWAL', '=', 'ps.ID_TR_JADWAL')
                ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'ps.ID_SISWA_KELAS')
                ->join('mst_kelas as mk', 'mk.ID_KELAS', '=', 'tj.ID_KELAS')
                ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
                ->join('mst_mapel as mm', 'mm.KODE_MAPEL', '=', 'tj.KODE_MAPEL')
                ->whereIn('ps.ID_TR_JADWAL', $jadwalIds)
                ->where(fn ($query) => $this->whereActive($query, 'mk.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'mm.IS_DELETE'))
                ->select(
                    'tj.ID_KELAS',
                    'tj.KODE_MAPEL',
                    DB::raw("SUM(CASE WHEN UPPER(COALESCE(ps.STATUS_PRESENSI_SISWA, '')) = 'H' THEN 1 ELSE 0 END) as hadir"),
                    DB::raw('COUNT(*) as total_presensi')
                )
                ->groupBy('tj.ID_KELAS', 'tj.KODE_MAPEL')
                ->get()
                ->keyBy(fn ($row) => $row->ID_KELAS . '|' . $row->KODE_MAPEL);

            $kelasMapel = $pairs->map(function ($pair) use ($jadwalGuru, $jumlahSiswaPerKelas, $nilaiPerPair, $presensiPerPair) {
                [$idKelas, $kodeMapel] = explode('|', $pair);
                $sample = $jadwalGuru->first(fn ($item) => (string) $item->ID_KELAS === (string) $idKelas && (string) $item->KODE_MAPEL === (string) $kodeMapel);
                $jumlahSiswa = (int) ($jumlahSiswaPerKelas[$idKelas] ?? 0);
                $nilaiRow = $nilaiPerPair[$pair] ?? null;
                $presensiRow = $presensiPerPair[$pair] ?? null;
                $hadir = (int) ($presensiRow->hadir ?? 0);
                $totalPresensi = (int) ($presensiRow->total_presensi ?? 0);
                $persentaseHadir = $totalPresensi > 0 ? round(($hadir / $totalPresensi) * 100, 2) : 0;

                return [
                    'id_kelas' => (int) $idKelas,
                    'kode_kelas' => $sample->KODE_KELAS ?? ('KLS-' . $idKelas),
                    'kode_mapel' => $kodeMapel,
                    'nama_mapel' => $sample->NAMA_MAPEL ?? $kodeMapel,
                    'jumlah_siswa' => $jumlahSiswa,
                    'rata_nilai' => round((float) ($nilaiRow->rata_nilai ?? 0), 2),
                    'hadir' => $hadir,
                    'total_presensi' => $totalPresensi,
                    'persentase_hadir' => $persentaseHadir,
                ];
            })->values();

            $ringkasanSiswa = DB::table('siswa_kelas as sk')
                ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
                ->join('mst_kelas as mk', 'mk.ID_KELAS', '=', 'sk.ID_KELAS')
                ->whereIn('sk.ID_KELAS', $kelasIds)
                ->where(fn ($query) => $this->whereActive($query, 'mk.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                ->select(
                    'sk.ID_SISWA_KELAS',
                    'ms.NAMA_SISWA_TETAP',
                    'mk.KODE_KELAS',
                    'sk.ID_KELAS'
                )
                ->get();

            $nilaiPerSiswa = DB::table('dt_nilai as dn')
                ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'dn.ID_SISWA_KELAS')
                ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
                ->join('mst_kelas as mk', 'mk.ID_KELAS', '=', 'sk.ID_KELAS')
                ->join('mst_mapel as mm', 'mm.KODE_MAPEL', '=', 'dn.KODE_MAPEL')
                ->whereIn('dn.ID_SISWA_KELAS', $ringkasanSiswa->pluck('ID_SISWA_KELAS'))
                ->whereIn('dn.KODE_MAPEL', $mapelCodes)
                ->where(fn ($query) => $this->whereActive($query, 'mk.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'mm.IS_DELETE'))
                ->where(function ($query) {
                    $query->whereNull('dn.JENIS_NILAI')
                        ->orWhere('dn.JENIS_NILAI', 'Nilai Akhir');
                })
                ->select('dn.ID_SISWA_KELAS', DB::raw('AVG(dn.NILAI_KOMPONEN) as rata_nilai'))
                ->groupBy('dn.ID_SISWA_KELAS')
                ->pluck('rata_nilai', 'ID_SISWA_KELAS');

            $presensiPerSiswa = DB::table('presensi_siswa as ps')
                ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'ps.ID_SISWA_KELAS')
                ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
                ->join('mst_kelas as mk', 'mk.ID_KELAS', '=', 'sk.ID_KELAS')
                ->whereIn('ps.ID_TR_JADWAL', $jadwalIds)
                ->where(fn ($query) => $this->whereActive($query, 'mk.IS_DELETE'))
                ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                ->select(
                    'ps.ID_SISWA_KELAS',
                    DB::raw("SUM(CASE WHEN UPPER(COALESCE(ps.STATUS_PRESENSI_SISWA, '')) = 'H' THEN 1 ELSE 0 END) as hadir"),
                    DB::raw('COUNT(*) as total_presensi')
                )
                ->groupBy('ps.ID_SISWA_KELAS')
                ->get()
                ->keyBy('ID_SISWA_KELAS');

            $ringkasanSiswaFormatted = $ringkasanSiswa->map(function ($siswa) use ($nilaiPerSiswa, $presensiPerSiswa) {
                $nilai = (float) ($nilaiPerSiswa[$siswa->ID_SISWA_KELAS] ?? 0);
                $presensi = $presensiPerSiswa[$siswa->ID_SISWA_KELAS] ?? null;
                $hadir = (int) ($presensi->hadir ?? 0);
                $totalPresensi = (int) ($presensi->total_presensi ?? 0);

                return [
                    'id_siswa_kelas' => (int) $siswa->ID_SISWA_KELAS,
                    'nama_siswa' => $siswa->NAMA_SISWA_TETAP,
                    'kode_kelas' => $siswa->KODE_KELAS,
                    'rata_nilai' => round($nilai, 2),
                    'persentase_hadir' => $totalPresensi > 0 ? round(($hadir / $totalPresensi) * 100, 2) : 0,
                ];
            })->sortBy('nama_siswa')->take(100)->values();

            $totalSiswa = $kelasMapel->sum('jumlah_siswa');
            $avgNilai = $kelasMapel->count() > 0 ? round($kelasMapel->avg('rata_nilai'), 2) : 0;
            $avgHadir = $kelasMapel->count() > 0 ? round($kelasMapel->avg('persentase_hadir'), 2) : 0;

            return response()->json([
                'message' => 'Data dashboard guru mapel berhasil diambil',
                'data' => [
                    'summary_cards' => [
                        'kelas_diampu' => (int) $kelasMapel->count(),
                        'jumlah_siswa' => (int) $totalSiswa,
                        'rata_nilai' => $avgNilai,
                        'persentase_hadir' => $avgHadir,
                    ],
                    'kelas_mapel' => $kelasMapel,
                    'ringkasan_siswa' => $ringkasanSiswaFormatted,
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Gagal memuat dashboard guru mapel',
                'errors' => app()->environment('local') ? ['exception' => [$th->getMessage()]] : null,
            ], 500);
        }
    }

    public function waliKelas(Request $request)
    {
        /** @var Karyawan|null $user */
        $user = $request->user();
        if (! $user instanceof Karyawan) {
            return response()->json([
                'message' => 'User tidak valid',
                'data' => [
                    'summary' => [
                        'kelas_diampu' => 0,
                        'jumlah_siswa' => 0,
                        'rata_nilai_kelas' => 0,
                        'persentase_hadir' => 0,
                    ],
                    'kelas' => [],
                ],
            ]);
        }

        $kelasDiampu = TrJadwal::query()
            ->where('NIP_KARYAWAN', $user->NIP_KARYAWAN)
            ->whereNotNull('ID_KELAS')
            ->distinct()
            ->pluck('ID_KELAS');

        if ($kelasDiampu->isEmpty()) {
            return response()->json([
                'message' => 'Data dashboard wali kelas berhasil diambil',
                'data' => [
                    'summary' => [
                        'kelas_diampu' => 0,
                        'jumlah_siswa' => 0,
                        'rata_nilai_kelas' => 0,
                        'persentase_hadir' => 0,
                    ],
                    'kelas' => [],
                ],
            ]);
        }

        $kelasRows = DB::table('mst_kelas as k')
            ->whereIn('k.ID_KELAS', $kelasDiampu)
            ->select('k.ID_KELAS', 'k.KODE_KELAS')
            ->orderBy('k.KODE_KELAS')
            ->get();

        $jumlahSiswaPerKelas = DB::table('siswa_kelas')
            ->whereIn('ID_KELAS', $kelasDiampu)
            ->select('ID_KELAS', DB::raw('COUNT(*) as jumlah_siswa'))
            ->groupBy('ID_KELAS')
            ->pluck('jumlah_siswa', 'ID_KELAS');

        $nilaiPerKelas = DB::table('dt_nilai as dn')
            ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'dn.ID_SISWA_KELAS')
            ->whereIn('sk.ID_KELAS', $kelasDiampu)
            ->where(function ($query) {
                $query->whereNull('dn.JENIS_NILAI')
                    ->orWhere('dn.JENIS_NILAI', 'Nilai Akhir');
            })
            ->select('sk.ID_KELAS', DB::raw('AVG(dn.NILAI_KOMPONEN) as rata_nilai'))
            ->groupBy('sk.ID_KELAS')
            ->pluck('rata_nilai', 'sk.ID_KELAS');

        $presensiPerKelas = DB::table('presensi_siswa as ps')
            ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'ps.ID_SISWA_KELAS')
            ->whereIn('sk.ID_KELAS', $kelasDiampu)
            ->select(
                'sk.ID_KELAS',
                DB::raw("SUM(CASE WHEN UPPER(COALESCE(ps.STATUS_PRESENSI_SISWA, '')) = 'H' THEN 1 ELSE 0 END) as hadir"),
                DB::raw('COUNT(*) as total_presensi')
            )
            ->groupBy('sk.ID_KELAS')
            ->get()
            ->keyBy('ID_KELAS');

        $kelas = $kelasRows->map(function ($item) use ($jumlahSiswaPerKelas, $nilaiPerKelas, $presensiPerKelas) {
            $idKelas = (int) $item->ID_KELAS;
            $jumlahSiswa = (int) ($jumlahSiswaPerKelas[$idKelas] ?? 0);
            $rataNilai = round((float) ($nilaiPerKelas[$idKelas] ?? 0), 2);
            $hadir = (int) ($presensiPerKelas[$idKelas]->hadir ?? 0);
            $totalPresensi = (int) ($presensiPerKelas[$idKelas]->total_presensi ?? 0);
            $persentaseHadir = $totalPresensi > 0 ? round(($hadir / $totalPresensi) * 100, 2) : 0;

            return [
                'id_kelas' => $idKelas,
                'kode_kelas' => $item->KODE_KELAS,
                'jumlah_siswa' => $jumlahSiswa,
                'rata_nilai' => $rataNilai,
                'hadir' => $hadir,
                'total_presensi' => $totalPresensi,
                'persentase_hadir' => $persentaseHadir,
            ];
        })->values();

        $totalSiswa = $kelas->sum('jumlah_siswa');
        $avgNilai = $kelas->count() > 0 ? round($kelas->avg('rata_nilai'), 2) : 0;
        $avgKehadiran = $kelas->count() > 0 ? round($kelas->avg('persentase_hadir'), 2) : 0;

        return response()->json([
            'message' => 'Data dashboard wali kelas berhasil diambil',
            'data' => [
                'summary' => [
                    'kelas_diampu' => $kelas->count(),
                    'jumlah_siswa' => $totalSiswa,
                    'rata_nilai_kelas' => $avgNilai,
                    'persentase_hadir' => $avgKehadiran,
                ],
                'kelas' => $kelas,
            ],
        ]);
    }

    public function pkl(Request $request)
    {
        $statusColumn = $this->pklStatusColumn();
        $taOptions = DB::table('ref_ta')
            ->select('TA')
            ->whereNotNull('TA')
            ->groupBy('TA')
            ->orderByDesc('TA')
            ->get();

        $defaultTa = DB::table('ref_ta')
            ->where('IS_CURRENT', 1)
            ->value('TA');
        $selectedTa = (string) ($request->input('ta') ?? ($defaultTa ?? optional($taOptions->first())->TA ?? ''));

        $distribusiMitra = DB::table('pkl_siswa as ps')
            ->join('mitra_pkl as mp', 'mp.ID_MITRA_PKL', '=', 'ps.ID_MITRA_PKL')
            ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'ps.ID_SISWA_TETAP')
            ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
            ->whereRaw("LOWER(COALESCE(mp.STATUS_MITRA_PKL, '')) = 'aktif'")
            ->select(
                'mp.NAMA_MITRA_PKL as nama_mitra',
                DB::raw('COUNT(ps.ID_PKL_SISWA) as jumlah_siswa')
            )
            ->groupBy('nama_mitra')
            ->orderByDesc('jumlah_siswa')
            ->get();

        $statusPkl = DB::table('pkl_siswa')
            ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'pkl_siswa.ID_SISWA_TETAP')
            ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
            ->select(
                DB::raw("COALESCE(NULLIF({$statusColumn}, ''), 'Tanpa Status') as status_pkl"),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('status_pkl')
            ->orderByDesc('jumlah')
            ->get();

        $nilaiSummaryAll = DB::table('pkl_siswa')
            ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'pkl_siswa.ID_SISWA_TETAP')
            ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
            ->selectRaw('AVG(NILAI_PKL) as rata_nilai')
            ->selectRaw('MIN(NILAI_PKL) as nilai_terendah')
            ->selectRaw('MAX(NILAI_PKL) as nilai_tertinggi')
            ->selectRaw('COUNT(NILAI_PKL) as total_dinilai')
            ->first();

        $nilaiSummary = DB::table('pkl_siswa')
            ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'pkl_siswa.ID_SISWA_TETAP')
            ->leftJoin('ref_ta as rt', 'rt.KODE_TA', '=', 'pkl_siswa.KODE_TA')
            ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
            ->when($selectedTa !== '', fn ($q) => $q->where('rt.TA', $selectedTa))
            ->selectRaw('AVG(NILAI_PKL) as rata_nilai')
            ->selectRaw('MIN(NILAI_PKL) as nilai_terendah')
            ->selectRaw('MAX(NILAI_PKL) as nilai_tertinggi')
            ->selectRaw('COUNT(NILAI_PKL) as total_dinilai')
            ->first();

        $jumlahMitraAktif = DB::table('mitra_pkl')
            ->whereRaw("LOWER(COALESCE(STATUS_MITRA_PKL, '')) = 'aktif'")
            ->count();

        return response()->json([
            'message' => 'Data dashboard PKL berhasil diambil',
            'data' => [
                'summary' => [
                    'jumlah_mitra_aktif' => $jumlahMitraAktif,
                    'total_siswa_pkl' => (int) DB::table('pkl_siswa')
                        ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'pkl_siswa.ID_SISWA_TETAP')
                        ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                        ->count(),
                    'rata_nilai_pkl' => round((float) ($nilaiSummaryAll->rata_nilai ?? 0), 2),
                    'total_siswa_dinilai' => (int) ($nilaiSummaryAll->total_dinilai ?? 0),
                ],
                'distribusi_mitra' => $distribusiMitra,
                'status_pkl' => $statusPkl,
                'tahun_ajaran' => [
                    'selected_ta' => $selectedTa,
                    'options' => $taOptions->map(fn ($item) => [
                        'ta' => (string) $item->TA,
                        'label' => (string) $item->TA,
                        'is_current' => (string) $item->TA === (string) $defaultTa,
                    ])->values(),
                ],
                'nilai_pkl' => [
                    'rata_nilai' => round((float) ($nilaiSummary->rata_nilai ?? 0), 2),
                    'nilai_terendah' => (float) ($nilaiSummary->nilai_terendah ?? 0),
                    'nilai_tertinggi' => (float) ($nilaiSummary->nilai_tertinggi ?? 0),
                    'total_dinilai' => (int) ($nilaiSummary->total_dinilai ?? 0),
                ],
            ],
        ]);
    }

    private function buildKaryawanDashboard(Karyawan $user, string $role)
    {
        $today = now()->toDateString();

        $jadwalHariIniQuery = TrJadwal::with('mapel')
            ->where('NIP_KARYAWAN', $user->NIP_KARYAWAN)
            ->whereDate('TGL_JADWAL', $today);

        $jadwalHariIni = (clone $jadwalHariIniQuery)->count();
        $aktivitasHariIni = (clone $jadwalHariIniQuery)
            ->orderBy('JAM_MULAI_MAPEL')
            ->get()
            ->map(function ($item) {
                return [
                    'mapel' => optional($item->mapel)->NAMA_MAPEL ?? $item->KODE_MAPEL,
                    'kelas' => '-',
                    'jam' => substr((string) $item->JAM_MULAI_MAPEL, 0, 5) . ' - ' . substr((string) $item->JAM_SELESAI_MAPEL, 0, 5),
                ];
            })
            ->values();

        $summaryCards = [
            'mapel_aktif' => MstMapel::where(function ($q) { $q->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0); })->count(),
            'jadwal_hari_ini' => $jadwalHariIni,
            'tugas_prioritas' => 0,
        ];

        if ($role === 'guru') {
            $authorizedMapels = $user->guruMapel()
                ->pluck('KODE_MAPEL')
                ->filter()
                ->values()
                ->all();

            $summaryCards['tugas_prioritas'] = empty($authorizedMapels)
                ? 0
                : DtNilai::whereIn('KODE_MAPEL', $authorizedMapels)
                    ->where('NILAI_KOMPONEN', '<', 75)
                    ->count();
        }

        if ($role === 'koordinator_pkl') {
            $statusColumn = $this->pklStatusColumn();
            $summaryCards['tugas_prioritas'] = PklSiswa::query()
                ->join('mst_siswa as ms', 'ms.ID_SISWA_TETAP', '=', 'pkl_siswa.ID_SISWA_TETAP')
                ->where(fn ($query) => $this->whereActive($query, 'ms.IS_DELETE'))
                ->whereNull('pkl_siswa.NIP_KARYAWAN')
                ->where("pkl_siswa.{$statusColumn}", '!=', 'Dibatalkan')
                ->count();
        }

        return response()->json([
            'nama_guru' => $this->resolveDisplayName($user),
            'role' => $role,
            'summary_cards' => $summaryCards,
            'administrasi' => $this->defaultAdministrasi(),
            'aktivitas_hari_ini' => $aktivitasHariIni,
            'progress_rapor' => $this->defaultProgressRapor($role === 'guru' ? $user : null),
        ]);
    }

    private function buildSiswaDashboard(MstSiswa $user, string $role)
    {
        $statusColumn = $this->pklStatusColumn();

        $summaryCards = [
            'mapel_aktif' => 0,
            'jadwal_hari_ini' => 0,
            'tugas_prioritas' => PklSiswa::where('ID_SISWA_TETAP', $user->ID_SISWA_TETAP)
                ->where($statusColumn, '!=', 'Dibatalkan')
                ->count(),
        ];

        return response()->json([
            'nama_guru' => $this->resolveDisplayName($user),
            'role' => $role,
            'summary_cards' => $summaryCards,
            'administrasi' => $this->defaultAdministrasi(),
            'aktivitas_hari_ini' => collect(),
            'progress_rapor' => $this->defaultProgressRapor(),
        ]);
    }

    private function defaultAdministrasi(): array
    {
        $mapelAktif = MstMapel::where(function ($q) { $q->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0); })->count();

        return [
            [
                'label' => 'CP & ATP',
                'status' => (string) $mapelAktif,
                'statusClass' => $mapelAktif > 0 ? 'success' : 'warning',
            ],
            [
                'label' => 'Prota & Prosem',
                'status' => '0',
                'statusClass' => 'warning',
            ],
            [
                'label' => 'KKTP',
                'status' => '0',
                'statusClass' => 'warning',
            ],
            [
                'label' => 'Modul Ajar',
                'status' => '0',
                'statusClass' => 'warning',
            ],
            [
                'label' => 'Lesson Plan Mingguan',
                'status' => '0',
                'statusClass' => 'warning',
            ],
        ];
    }

    private function defaultProgressRapor(?Karyawan $guru = null): array
    {
        if ($guru) {
            $authorizedMapels = $guru->guruMapel()
                ->pluck('KODE_MAPEL')
                ->filter()
                ->values()
                ->all();

            $totalNilai = empty($authorizedMapels)
                ? 0
                : DtNilai::whereIn('KODE_MAPEL', $authorizedMapels)->count();
            $totalPresensi = empty($authorizedMapels)
                ? 0
                : PresensiSiswa::whereHas('jadwal', fn ($q) => $q->where('NIP_KARYAWAN', $guru->NIP_KARYAWAN))->count();
            $totalRapor = empty($authorizedMapels)
                ? 0
                : TrRapor::whereIn('KODE_MAPEL', $authorizedMapels)->count();
        } else {
            $totalNilai = DtNilai::count();
            $totalPresensi = PresensiSiswa::count();
            $totalRapor = TrRapor::count();
        }

        return [
            [
                'label' => 'Nilai Mata Pelajaran',
                'value' => $totalNilai > 0 ? 100 : 0,
                'fillClass' => 'blue-fill',
            ],
            [
                'label' => 'Data Sikap',
                'value' => 0,
                'fillClass' => 'orange-fill',
            ],
            [
                'label' => 'Input Presensi',
                'value' => $totalPresensi > 0 ? 100 : 0,
                'fillClass' => 'green-fill',
            ],
            [
                'label' => 'Ekstrakurikuler',
                'value' => $totalRapor > 0 ? 100 : 0,
                'fillClass' => 'red-fill',
            ],
        ];
    }

    private function resolveDisplayName($user): string
    {
        if ($user instanceof Karyawan) {
            return (string) $user->NAMA_KARYAWAN;
        }

        if ($user instanceof MstSiswa) {
            return (string) $user->NAMA_SISWA_TETAP;
        }

        return 'Pengguna';
    }

    private function resolveHariIndonesia(int $dayOfWeekIso): string
    {
        return match ($dayOfWeekIso) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => 'Minggu',
        };
    }
}
