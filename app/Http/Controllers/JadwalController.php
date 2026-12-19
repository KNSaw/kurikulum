<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrJadwal;
use App\Models\RefTa;
use App\Models\SiswaKelas;
use App\Models\MstKelas;
use App\Models\TrLessonPlan;
use App\Models\GuruMapel;
use App\Services\JadwalService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class JadwalController extends Controller
{
    protected $service;

    public function __construct(JadwalService $service)
    {
        $this->service = $service;
    }

    private function nextJadwalId(): int
    {
        return ((int) TrJadwal::max('ID_TR_JADWAL')) + 1;
    }

        public function jadwalByKelasGrouped(Request $request)
    {
        $kelas = $request->kelas;

        $data = collect($this->service->getJadwalByKelas($kelas));

        $grouped = $data->groupBy('hari');

        return response()->json([
            'success' => true,
            'data' => $grouped
        ]);
    }

    public function kelasByTahunAjaran(Request $request)
    {
        $tahunAjaran = $request->tahun_ajaran;

        $kelasIds = SiswaKelas::query()
            ->when($tahunAjaran, fn($q) => $q->where('KODE_TA', $tahunAjaran))
            ->pluck('ID_KELAS')
            ->filter()
            ->unique()
            ->values();

        $kelas = MstKelas::query()
            ->whereIn('ID_KELAS', $kelasIds)
            ->orderBy('KODE_KELAS')
            ->get()
            ->map(fn($k) => [
                'id' => $k->ID_KELAS,
                'nama' => $k->KODE_KELAS
            ]);

        return response()->json([
            'success' => true,
            'data' => $kelas
        ]);
    }
    public function generate(Request $request)
    {
        try {
            $result = $this->service->generateGlobalSchedule(
                $request->mapel_config ?? [],
                $request->kelas,
                $request->tahun_ajaran
            );

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate jadwal',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function store(Request $request)
    {
        $request->validate([
            'NIP_KARYAWAN' => 'required',
            'KODE_MAPEL' => 'required',
            'ID_KELAS' => 'required',
            'HARI_JADWAL' => 'required',
            'TGL_JADWAL' => 'required|date',
            'JAM_MULAI_MAPEL' => 'required',
            'JAM_SELESAI_MAPEL' => 'required',
            'RUANGAN_MAPEL' => 'required',
        ]);

        try {

            $conflict = TrJadwal::where('HARI_JADWAL', $request->HARI_JADWAL)
                ->where(function ($q) use ($request) {
                    $q->where('NIP_KARYAWAN', $request->NIP_KARYAWAN)
                      ->orWhere('ID_KELAS', $request->ID_KELAS)
                      ->orWhere('RUANGAN_MAPEL', $request->RUANGAN_MAPEL);
                })
                ->where(function ($q) use ($request) {
                    $q->where('JAM_MULAI_MAPEL', '<', $request->JAM_SELESAI_MAPEL)
                    ->where('JAM_SELESAI_MAPEL', '>', $request->JAM_MULAI_MAPEL);
                })
                ->exists();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal bentrok!'
                ], 400);
            }

            $jadwal = TrJadwal::create([
                'ID_TR_JADWAL' => $this->nextJadwalId(),
                'NIP_KARYAWAN' => $request->NIP_KARYAWAN,
                'KODE_MAPEL' => $request->KODE_MAPEL,
                'ID_KELAS' => $request->ID_KELAS,
                'HARI_JADWAL' => $request->HARI_JADWAL,
                'TGL_JADWAL' => $request->TGL_JADWAL,
                'JAM_MULAI_MAPEL' => $request->JAM_MULAI_MAPEL,
                'JAM_SELESAI_MAPEL' => $request->JAM_SELESAI_MAPEL,
                'RUANGAN_MAPEL' => $request->RUANGAN_MAPEL,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jadwal berhasil dibuat',
                'data' => $this->service->formatJadwal($jadwal)
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat jadwal',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function index(Request $request)
    {
        try {
            if ($request->kelas) {
                $data = collect(
                    $this->service->getJadwalByKelas(
                        $request->kelas,
                        $request->tahun_ajaran
                    )
                );
            } else {
                $data = collect($this->service->getAllJadwal());
            }

            if ($request->kelas) {
                $data = $data->where('kelas', (int) $request->kelas);
            }

            if ($request->guru) {
                $data = $data->where('guru', $request->guru);
            }

            if ($request->tahun_ajaran) {
                $data = $data->where('tahun_ajaran', $request->tahun_ajaran);
            }

            if ($request->search) {
                $search = strtolower($request->search);

                $data = $data->filter(function ($j) use ($search) {
                    return str_contains(strtolower($j['mapel'] ?? ''), $search)
                        || str_contains(strtolower($j['guru'] ?? ''), $search)
                        || str_contains(strtolower($j['hari'] ?? ''), $search)
                        || str_contains(strtolower($j['ruangan'] ?? ''), $search)
                        || str_contains(strtolower($j['kelas_label'] ?? ''), $search);
                });
            }

            return response()->json([
                'success' => true,
                'data' => $data->values()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil jadwal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /* ===================== GURU ===================== */

    public function jadwalGuru(Request $request)
    {
        $user = auth()->user();

        $jadwal = TrJadwal::with(['mapel', 'guru', 'kelas'])
            ->where('NIP_KARYAWAN', $user->NIP_KARYAWAN)
            ->orderBy('HARI_JADWAL')
            ->orderBy('JAM_MULAI_MAPEL')
            ->get();

        $result = $jadwal->map(function ($j) {
            return [
                'id' => $j->ID_JADWAL,
                'hari' => $j->HARI_JADWAL,
                'jam' => $j->JAM_MULAI_MAPEL . ' - ' . $j->JAM_SELESAI_MAPEL,
                'mapel' => $j->mapel?->NAMA_MAPEL,
                'guru' => $j->guru?->NAMA_KARYAWAN,
                'kelas' => $j->kelas?->NAMA_KELAS,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    public function jadwalGuruByHari(Request $request)
    {
        $nip = auth()->user()->NIP_KARYAWAN;

        $data = TrJadwal::with(['guru', 'mapel'])
            ->where('NIP_KARYAWAN', $nip)
            ->where('HARI_JADWAL', $request->hari)
            ->get()
            ->map(fn($j) => $this->service->formatJadwal($j));

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /* ===================== SISWA ===================== */

    public function jadwalSiswa(Request $request)
{
    $user = auth()->user();

    $jadwal = TrJadwal::with(['mapel', 'guru', 'kelas'])
        ->where('ID_KELAS', $user->ID_KELAS)
        ->orderBy('HARI_JADWAL')
        ->orderBy('JAM_MULAI_MAPEL')
        ->get();

    $result = $jadwal->map(function ($j) {
        return [
            'id' => $j->ID_JADWAL,
            'hari' => $j->HARI_JADWAL,
            'jam' => $j->JAM_MULAI_MAPEL . ' - ' . $j->JAM_SELESAI_MAPEL,
            'mapel' => $j->mapel?->NAMA_MAPEL,
            'guru' => $j->guru?->NAMA_KARYAWAN,
            'kelas' => $j->kelas?->NAMA_KELAS,
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $result
    ]);
}

    public function jadwalSiswaByHari(Request $request)
    {
        $kelas = auth()->user()->ID_KELAS;

        $data = TrJadwal::with(['guru', 'mapel'])
            ->where('ID_KELAS', $kelas)
            ->where('HARI_JADWAL', $request->hari)
            ->get()
            ->map(fn($j) => $this->service->formatJadwal($j));

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /* ===================== UPDATE ===================== */

    public function update(Request $request, $id)
    {
        try {
            $jadwal = TrJadwal::findOrFail($id);

            $request->validate([
                'NIP_KARYAWAN' => 'required',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jadwal berhasil diupdate',
                'data' => $this->service->formatJadwal($jadwal)
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal tidak ditemukan'
            ], 404);
        }
    }

    /* ===================== DELETE ===================== */

    public function destroy($id)
    {
        try {
            TrJadwal::findOrFail($id);
            $this->service->deleteScheduleById((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Jadwal berhasil dihapus'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal hapus jadwal',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show($id)
    {
        try {
            $jadwal = TrJadwal::with(['guru', 'mapel'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $this->service->formatJadwal($jadwal)
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal tidak ditemukan'
            ], 404);
        }
    }

    public function tahunAjaranAktif()
    {
        $ta = RefTa::query()
            ->where('IS_CURRENT', 1)
            ->first();

        return response()->json([
            'success' => true,
            'data' => $ta ? [
                'KODE_TA' => $ta->KODE_TA,
                'TA' => $ta->TA,
                'SEMESTER' => $ta->SEMESTER,
                'TAHUN_AJARAN' => trim(($ta->TA ?? '') . ' - ' . ($ta->SEMESTER ?? '')),
            ] : null,
        ]);
    }

        public function previewConflict(Request $request)
    {
        $data = $request->input('jadwal');

        $conflicts = [];

        foreach ($data as $item) {
            $exists = TrJadwal::where('HARI_JADWAL', $item['hari'])
                ->where(function ($q) use ($item) {
                    $q->where('NIP_KARYAWAN', $item['NIP_KARYAWAN'])
                    ->orWhere('ID_KELAS', $item['ID_KELAS'])
                    ->orWhere('RUANGAN_MAPEL', $item['RUANGAN_MAPEL']);
                })
                ->exists();

            if ($exists) {
                $conflicts[] = $item;
            }
        }

        return response()->json([
            'success' => true,
            'conflicts' => $conflicts
        ]);
    }

    public function mapelByKelas(Request $request)
    {
        $kelas = $request->kelas;
        $lessonPlans = TrLessonPlan::with(['mapel'])
            ->where('ID_KELAS', $kelas)
            ->get();

        $result = $lessonPlans->map(function ($lp) {
            $guruOptions = GuruMapel::where('KODE_MAPEL', $lp->mapel->KODE_MAPEL)
                ->with('guru')
                ->get()
                ->map(fn($g) => [
                    'nip' => $g->NIP_KARYAWAN,
                    'nama' => $g->guru->NAMA_KARYAWAN
                ]);

            return [
                'mapel' => $lp->mapel->NAMA_MAPEL,
                'kode_mapel' => $lp->mapel->KODE_MAPEL,
                'selected_guru' => $guruOptions->first()['nip'] ?? null,
                'guru_options' => $guruOptions,
            ];
        })->unique('kode_mapel')->values();

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    public function autoResolve(Request $request)
    {
        try {
            $kelas = $request->kelas;
            $tahunAjaran = $request->tahun_ajaran;

            $result = $this->service->autoResolveConflicts($kelas, $tahunAjaran);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal auto-resolve',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function forcePlace(Request $request)
    {
        $request->validate([
            'ID_KELAS' => 'required',
            'TAHUN_AJARAN' => 'required',
            'NIP_KARYAWAN' => 'required_without:jadwal_manual',
            'KODE_MAPEL' => 'required_without:jadwal_manual',
            'HARI_JADWAL' => 'required_without:jadwal_manual',
            'JAM_MULAI_MAPEL' => 'required_without:jadwal_manual',
            'JAM_SELESAI_MAPEL' => 'required_without:jadwal_manual',
            'RUANGAN_MAPEL' => 'required_without:jadwal_manual',
        ]);

        try {
            $jadwalManual = $request->input('jadwal_manual');

            if (empty($jadwalManual)) {
                $jadwalManual = [[
                    'NIP_KARYAWAN' => $request->NIP_KARYAWAN,
                    'KODE_MAPEL' => $request->KODE_MAPEL,
                    'HARI_JADWAL' => $request->HARI_JADWAL,
                    'JAM_MULAI_MAPEL' => $request->JAM_MULAI_MAPEL,
                    'JAM_SELESAI_MAPEL' => $request->JAM_SELESAI_MAPEL,
                    'RUANGAN_MAPEL' => $request->RUANGAN_MAPEL,
                ]];
            }

            $result = $this->service->forcePlaceAndAutoFill(
                $request->ID_KELAS,
                $request->TAHUN_AJARAN,
                $jadwalManual
            );

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal force place',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
