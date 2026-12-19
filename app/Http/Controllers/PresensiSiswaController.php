<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Exports\PresensiKelasSemesterExport;
use App\Models\Karyawan;
use App\Models\MstKelas;
use App\Models\MstMapel;
use App\Models\MstSiswa;
use App\Models\PresensiSiswa;
use App\Models\RefTa;
use App\Models\SiswaKelas;
use App\Models\TrJadwal;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class PresensiSiswaController extends Controller
{
    private const STATUS_VALID = ['H', 'S', 'I', 'A'];

    // Mengambil opsi kelas untuk kebutuhan filter atau form presensi.
    public function kelasOptions(Request $request)
    {
        $data = MstKelas::whereIn('ID_KELAS', $this->getAuthorizedTeachingClassIds($request))
            ->orderBy('KODE_KELAS', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id_kelas' => $item->ID_KELAS,
                    'nama_kelas' => $item->KODE_KELAS,
                ];
            });

        return response()->json([
            'message' => 'Data kelas berhasil diambil',
            'data' => $data,
        ]);
    }

    // Mengambil opsi mapel untuk kebutuhan filter atau form presensi.
    public function mapelOptions(Request $request)
    {
        $data = MstMapel::whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
            ->orderBy('NAMA_MAPEL', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'kode_mapel' => $item->KODE_MAPEL,
                    'nama_mapel' => $item->NAMA_MAPEL,
                ];
            });

        return response()->json([
            'message' => 'Data mapel berhasil diambil',
            'data' => $data,
        ]);
    }

    // Mengambil opsi jadwal agar guru mapel bisa memilih kelas/jadwal yang akan dipresensi.
    public function jadwalOptions(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|exists:mst_mapel,KODE_MAPEL',
            'id_kelas' => 'nullable|integer|exists:mst_kelas,ID_KELAS',
        ]);

        $this->ensureGuruCanAccessMapel($request, $request->kode_mapel);

        if ($request->filled('id_kelas')) {
            $this->ensureGuruCanAccessClass($request, (int) $request->id_kelas, $request->kode_mapel);
        }

        $query = $this->getAuthorizedJadwalQuery($request)
            ->with(['mapel', 'guru'])
            ->where('KODE_MAPEL', $request->kode_mapel);

        if ($request->filled('id_kelas')) {
            $query->where('ID_KELAS', $request->id_kelas);
        }

        $data = $query
            ->orderBy('TGL_JADWAL', 'desc')
            ->get()
            ->map(function ($item) {
                $tanggal = $item->TGL_JADWAL
                    ? date('d-m-Y', strtotime($item->TGL_JADWAL))
                    : '-';

                $hari = $item->HARI_JADWAL ?: '-';
                $jamMulai = $item->JAM_MULAI_MAPEL ?: '-';
                $jamSelesai = $item->JAM_SELESAI_MAPEL ?: '-';

                return [
                    'id_tr_jadwal' => $item->ID_TR_JADWAL,
                    'id_kelas' => $item->ID_KELAS,
                    'kode_mapel' => $item->KODE_MAPEL,
                    'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
                    'nama_guru' => optional($item->guru)->NAMA_KARYAWAN,
                    'tanggal' => $item->TGL_JADWAL,
                    'label_jadwal' => $hari . ' | ' . $tanggal . ' | ' . $jamMulai . ' - ' . $jamSelesai,
                ];
            });

        return response()->json([
            'message' => 'Data jadwal berhasil diambil',
            'data' => $data,
        ]);
    }

    // Menampilkan daftar presensi dalam satu jadwal dan bisa difilter status atau nama siswa.
    public function index(Request $request)
    {
        $request->validate([
            'id_tr_jadwal' => 'required|integer|exists:tr_jadwal,ID_TR_JADWAL',
            'status' => ['nullable', Rule::in(self::STATUS_VALID)],
            'search' => 'nullable|string',
        ]);

        $jadwal = $this->ensureGuruCanAccessJadwal($request, (int) $request->id_tr_jadwal);

        $presensiBySiswa = PresensiSiswa::with([
            'jadwal.mapel',
            'siswaKelas.siswa',
        ])->where('ID_TR_JADWAL', $request->id_tr_jadwal)
            ->get()
            ->keyBy('ID_SISWA_KELAS');

        $query = SiswaKelas::with('siswa')
            ->where('ID_KELAS', $jadwal->ID_KELAS);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                    ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('ID_SISWA_KELAS')
            ->get()
            ->map(function ($siswaKelas) use ($presensiBySiswa, $jadwal) {
                $presensi = $presensiBySiswa->get($siswaKelas->ID_SISWA_KELAS);
                $status = strtoupper((string) ($presensi?->STATUS_PRESENSI_SISWA ?? ''));

                return [
                    'id_presensi_siswa' => $presensi?->ID_PRESENSI_SISWA,
                    'id_siswa_kelas' => $siswaKelas->ID_SISWA_KELAS,
                    'id_tr_jadwal' => $jadwal->ID_TR_JADWAL,
                    'nisn' => optional($siswaKelas->siswa)->NISN_SISWA,
                    'nama' => optional($siswaKelas->siswa)->NAMA_SISWA_TETAP,
                    'status' => $status !== '' ? $status : null,
                    'status_label' => $this->mapStatusLabel($status),
                    'kode_mapel' => $jadwal->KODE_MAPEL,
                    'nama_mapel' => optional($jadwal->mapel)->NAMA_MAPEL,
                    'tanggal_jadwal' => $jadwal->TGL_JADWAL,
                    'id_kelas' => $jadwal->ID_KELAS,
                ];
            })
            ->filter(function (array $item) use ($request) {
                if (! $request->filled('status')) {
                    return true;
                }

                return $item['status'] === strtoupper((string) $request->status);
            })
            ->values();

        return response()->json([
            'message' => 'Data presensi berhasil diambil',
            'data' => $data,
        ]);
    }

    // Generate presensi harian per minggu berdasarkan jadwal dan anggota kelas.
    public function generateMingguan(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'id_kelas' => 'nullable|integer|exists:mst_kelas,ID_KELAS',
            'status_default' => ['nullable', Rule::in(self::STATUS_VALID)],
        ]);

        $statusDefault = strtoupper($request->status_default ?? 'A');

        if ($request->filled('id_kelas')) {
            $this->ensureGuruCanAccessClass($request, (int) $request->id_kelas);
        }

        $jadwalList = $this->getAuthorizedJadwalQuery($request)
            ->whereBetween('TGL_JADWAL', [$request->tanggal_mulai, $request->tanggal_selesai])
            ->when($request->filled('id_kelas'), fn ($q) => $q->where('ID_KELAS', $request->id_kelas))
            ->get(['ID_TR_JADWAL', 'ID_KELAS', 'TGL_JADWAL']);

        if ($jadwalList->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ada jadwal pada rentang tanggal tersebut',
                'data' => [
                    'jadwal_ditemukan' => 0,
                    'berhasil_dibuat' => 0,
                    'sudah_ada' => 0,
                ],
            ]);
        }

        $kelasIds = $jadwalList->pluck('ID_KELAS')->filter()->unique()->values();
        $siswaByKelas = SiswaKelas::query()
            ->whereIn('ID_KELAS', $kelasIds)
            ->get(['ID_SISWA_KELAS', 'ID_KELAS'])
            ->groupBy('ID_KELAS');

        $pairList = [];
        foreach ($jadwalList as $jadwal) {
            $anggotaKelas = $siswaByKelas->get($jadwal->ID_KELAS, collect());
            foreach ($anggotaKelas as $siswa) {
                $pairList[] = [
                    'ID_TR_JADWAL' => $jadwal->ID_TR_JADWAL,
                    'ID_SISWA_KELAS' => $siswa->ID_SISWA_KELAS,
                ];
            }
        }

        if (empty($pairList)) {
            return response()->json([
                'message' => 'Generate selesai, tetapi tidak ada pasangan jadwal-siswa yang dapat diproses',
                'data' => [
                    'jadwal_ditemukan' => $jadwalList->count(),
                    'berhasil_dibuat' => 0,
                    'sudah_ada' => 0,
                ],
            ]);
        }

        $created = 0;
        $exists = 0;

        DB::transaction(function () use ($pairList, $statusDefault, &$created, &$exists) {
            foreach ($pairList as $pair) {
                $existing = PresensiSiswa::query()
                    ->where('ID_TR_JADWAL', $pair['ID_TR_JADWAL'])
                    ->where('ID_SISWA_KELAS', $pair['ID_SISWA_KELAS'])
                    ->first();

                if ($existing) {
                    $exists++;
                    continue;
                }

                PresensiSiswa::create([
                    'ID_TR_JADWAL' => $pair['ID_TR_JADWAL'],
                    'ID_SISWA_KELAS' => $pair['ID_SISWA_KELAS'],
                    'STATUS_PRESENSI_SISWA' => $statusDefault,
                ]);
                $created++;
            }
        });

        return response()->json([
            'message' => 'Generate presensi mingguan berhasil',
            'data' => [
                'jadwal_ditemukan' => $jadwalList->count(),
                'pasangan_diproses' => count($pairList),
                'berhasil_dibuat' => $created,
                'sudah_ada' => $exists,
            ],
        ]);
    }

    // Menyimpan presensi siswa secara massal untuk satu jadwal yang dipilih guru mapel.
    public function storeBulk(Request $request)
    {
        $request->validate([
            'id_tr_jadwal' => 'required|integer|exists:tr_jadwal,ID_TR_JADWAL',
            'data' => 'required|array|min:1',
            'data.*.id_siswa_kelas' => 'required|integer|exists:siswa_kelas,ID_SISWA_KELAS',
            'data.*.status_presensi_siswa' => ['required', Rule::in(self::STATUS_VALID)],
        ]);

        $jadwal = $this->ensureGuruCanAccessJadwal($request, (int) $request->id_tr_jadwal);

        DB::transaction(function () use ($request, $jadwal) {
            foreach ($request->data as $row) {
                $this->ensureStudentBelongsToJadwalClass((int) $row['id_siswa_kelas'], $jadwal);

                $existing = PresensiSiswa::where('ID_TR_JADWAL', $request->id_tr_jadwal)
                    ->where('ID_SISWA_KELAS', $row['id_siswa_kelas'])
                    ->first();

                if ($existing) {
                    $existing->STATUS_PRESENSI_SISWA = strtoupper($row['status_presensi_siswa']);
                    $existing->save();
                    continue;
                }

                PresensiSiswa::create([
                    'ID_TR_JADWAL' => $request->id_tr_jadwal,
                    'ID_SISWA_KELAS' => $row['id_siswa_kelas'],
                    'STATUS_PRESENSI_SISWA' => strtoupper($row['status_presensi_siswa']),
                ]);
            }
        });

        return response()->json([
            'message' => 'Presensi siswa berhasil disimpan',
        ]);
    }

    // Mengubah satu status presensi jika guru perlu koreksi H, S, I, atau A.
    public function update(Request $request, int $id)
    {
        $request->validate([
            'status_presensi_siswa' => ['required', Rule::in(self::STATUS_VALID)],
        ]);

        $presensi = PresensiSiswa::with('jadwal')->findOrFail($id);
        $this->ensureGuruCanAccessJadwal($request, (int) $presensi->ID_TR_JADWAL);
        $presensi->STATUS_PRESENSI_SISWA = strtoupper($request->status_presensi_siswa);
        $presensi->save();

        return response()->json([
            'message' => 'Status presensi berhasil diperbarui',
            'data' => $this->mapPresensiRow($presensi->load(['jadwal.mapel', 'siswaKelas.siswa'])),
        ]);
    }

    // Menampilkan ringkasan jumlah hadir, sakit, izin, dan alpha untuk satu jadwal.
    public function summary(Request $request)
    {
        $request->validate([
            'id_tr_jadwal' => 'required|integer|exists:tr_jadwal,ID_TR_JADWAL',
        ]);

        $this->ensureGuruCanAccessJadwal($request, (int) $request->id_tr_jadwal);

        $base = PresensiSiswa::where('ID_TR_JADWAL', $request->id_tr_jadwal);

        return response()->json([
            'message' => 'Summary presensi berhasil diambil',
            'data' => [
                'hadir' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'H')->count(),
                'sakit' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'S')->count(),
                'izin' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'I')->count(),
                'alpha' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'A')->count(),
            ],
        ]);
    }

    // Menampilkan rekap presensi per siswa untuk kebutuhan guru mapel atau wali kelas.
    public function rekap(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'id_kelas' => 'nullable|integer',
        ]);

        if ($request->filled('id_kelas')) {
            $this->ensureGuruCanAccessClass($request, (int) $request->id_kelas);
        }

        $user = $this->getAuthenticatedKaryawan($request);
        $authorizedMapelCodes = $this->getAuthorizedMapelCodes($request);

        $query = PresensiSiswa::with([
            'jadwal.mapel',
            'siswaKelas.siswa',
        ])->whereHas('jadwal', function ($q) use ($request, $user, $authorizedMapelCodes) {
            $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN)
                ->whereIn('KODE_MAPEL', $authorizedMapelCodes)
                ->whereBetween('TGL_JADWAL', [$request->tanggal_mulai, $request->tanggal_selesai]);

            if ($request->filled('id_kelas')) {
                $q->where('ID_KELAS', $request->id_kelas);
            }
        });

        $data = $query->get()
            ->groupBy('ID_SISWA_KELAS')
            ->map(function ($items) {
                $first = $items->first();
                $total = $items->count();
                $hadir = $items->where('STATUS_PRESENSI_SISWA', 'H')->count();

                return [
                    'id_siswa_kelas' => $first->ID_SISWA_KELAS,
                    'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
                    'nama' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                    'hadir' => $hadir,
                    'sakit' => $items->where('STATUS_PRESENSI_SISWA', 'S')->count(),
                    'izin' => $items->where('STATUS_PRESENSI_SISWA', 'I')->count(),
                    'alpha' => $items->where('STATUS_PRESENSI_SISWA', 'A')->count(),
                    'total_presensi' => $total,
                    'persentase_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 2) : 0,
                ];
            })->values();

        return response()->json([
            'message' => 'Rekap presensi berhasil diambil',
            'data' => $data,
        ]);
    }

    // Mencari status presensi siswa berdasarkan NISN atau nama dalam rentang waktu tertentu.
    public function cariStatusSiswa(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'id_kelas' => 'nullable|integer',
        ]);

        if ($request->filled('id_kelas')) {
            $this->ensureGuruCanAccessClass($request, (int) $request->id_kelas);
        }

        $user = $this->getAuthenticatedKaryawan($request);
        $authorizedMapelCodes = $this->getAuthorizedMapelCodes($request);
        $search = $request->search;

        $query = PresensiSiswa::with(['jadwal.mapel', 'siswaKelas.siswa'])
            ->whereHas('jadwal', function ($q) use ($user, $authorizedMapelCodes) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN)
                    ->whereIn('KODE_MAPEL', $authorizedMapelCodes);
            })
            ->whereHas('siswaKelas.siswa', function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                    ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->whereBetween('TGL_JADWAL', [$request->tanggal_mulai, $request->tanggal_selesai]);
                if ($request->filled('id_kelas')) {
                    $q->where('ID_KELAS', $request->id_kelas);
                }
            });
        }

        $data = $query
            ->orderBy('ID_TR_JADWAL', 'desc')
            ->get()
            ->map(fn ($item) => $this->mapPresensiRow($item));

        return response()->json([
            'message' => 'Pencarian status presensi siswa berhasil',
            'data' => $data,
        ]);
    }

    // Menampilkan rekap presensi global untuk siswa yang login atau siswa yang dicari.
    public function rekapGlobalSiswa(Request $request)
    {
        $request->validate([
            'id_siswa_kelas' => 'nullable|integer|exists:siswa_kelas,ID_SISWA_KELAS',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $siswa = $this->getAuthenticatedSiswa($request);

        $query = PresensiSiswa::with(['siswaKelas.siswa', 'jadwal.mapel'])
            ->whereHas('siswaKelas', function ($q) use ($siswa) {
                $q->where('ID_SISWA_TETAP', $siswa->ID_SISWA_TETAP);
            });

        if ($request->filled('id_siswa_kelas')) {
            $query->where('ID_SISWA_KELAS', $request->id_siswa_kelas);
        }

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->whereBetween('TGL_JADWAL', [$request->tanggal_mulai, $request->tanggal_selesai]);
            });
        }

        $data = $query->get()
            ->groupBy('ID_SISWA_KELAS')
            ->map(function ($items) {
                $first = $items->first();
                $total = $items->count();
                $hadir = $items->where('STATUS_PRESENSI_SISWA', 'H')->count();
                $sakit = $items->where('STATUS_PRESENSI_SISWA', 'S')->count();
                $izin = $items->where('STATUS_PRESENSI_SISWA', 'I')->count();
                $alpha = $items->where('STATUS_PRESENSI_SISWA', 'A')->count();

                return [
                    'id_siswa_kelas' => $first->ID_SISWA_KELAS,
                    'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
                    'nama_siswa' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                    'total_presensi' => $total,
                    'jumlah_hadir' => $hadir,
                    'jumlah_sakit' => $sakit,
                    'jumlah_izin' => $izin,
                    'jumlah_alpha' => $alpha,
                    'persentase_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 2) : 0,
                ];
            })->values();

        return response()->json([
            'message' => 'Rekap presensi global siswa berhasil diambil',
            'data' => $data,
        ]);
    }

    // Menampilkan detail kehadiran siswa per mapel beserta persentasenya.
    public function detailPerMapel(Request $request)
    {
        $request->validate([
            'id_siswa_kelas' => 'nullable|integer|exists:siswa_kelas,ID_SISWA_KELAS',
            'nama_mapel' => 'nullable|string',
        ]);

        $siswa = $this->getAuthenticatedSiswa($request);

        $query = PresensiSiswa::with(['siswaKelas.siswa', 'jadwal.mapel'])
            ->whereHas('siswaKelas', function ($q) use ($siswa) {
                $q->where('ID_SISWA_TETAP', $siswa->ID_SISWA_TETAP);
            });

        if ($request->filled('id_siswa_kelas')) {
            $query->where('ID_SISWA_KELAS', $request->id_siswa_kelas);
        }

        if ($request->filled('nama_mapel')) {
            $query->whereHas('jadwal.mapel', function ($q) use ($request) {
                $q->where('NAMA_MAPEL', 'like', '%' . $request->nama_mapel . '%');
            });
        }

        $data = $query->get()
            ->groupBy(function ($item) {
                return (optional($item->jadwal)->KODE_MAPEL ?? '-') . '|' . (optional(optional($item->jadwal)->mapel)->NAMA_MAPEL ?? '-');
            })
            ->map(function ($items, $key) {
                [$kodeMapel, $namaMapel] = explode('|', $key);
                $total = $items->count();
                $hadir = $items->where('STATUS_PRESENSI_SISWA', 'H')->count();

                return [
                    'kode_mapel' => $kodeMapel,
                    'nama_mapel' => $namaMapel,
                    'total_pertemuan' => $total,
                    'hadir' => $hadir,
                    'sakit' => $items->where('STATUS_PRESENSI_SISWA', 'S')->count(),
                    'izin' => $items->where('STATUS_PRESENSI_SISWA', 'I')->count(),
                    'alpha' => $items->where('STATUS_PRESENSI_SISWA', 'A')->count(),
                    'persentase_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 2) : 0,
                ];
            })->values();

        return response()->json([
            'message' => 'Detail kehadiran per mapel berhasil diambil',
            'data' => $data,
        ]);
    }

    public function rekapKelasSemester(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'required|integer|exists:ref_ta,KODE_TA',
        ]);

        $data = $this->buildPresensiKelasSemester($request);

        return response()->json([
            'message' => 'Rekap presensi per kelas per semester berhasil diambil',
            'data' => $data,
        ]);
    }

    // Menampilkan rekap presensi global untuk siswa yang sedang login.
    public function rekapGlobalCurrentSiswa(Request $request)
    {
        /** @var MstSiswa|null $user */
        $user = $request->user();

        if (! $user instanceof MstSiswa) {
            return response()->json([
                'message' => 'User siswa tidak ditemukan.',
                'data' => [],
            ], 403);
        }

        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $siswaKelas = $this->resolveActiveSiswaKelas($user);

        if (! $siswaKelas) {
            return response()->json([
                'message' => 'Data kelas siswa belum terdaftar.',
                'data' => [],
            ], 404);
        }

        $query = PresensiSiswa::with(['siswaKelas.siswa', 'jadwal.mapel'])
            ->where('ID_SISWA_KELAS', $siswaKelas->ID_SISWA_KELAS);

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->whereBetween('TGL_JADWAL', [$request->tanggal_mulai, $request->tanggal_selesai]);
            });
        }

        $items = $query->get();
        $total = $items->count();
        $hadir = $items->where('STATUS_PRESENSI_SISWA', 'H')->count();
        $sakit = $items->where('STATUS_PRESENSI_SISWA', 'S')->count();
        $izin = $items->where('STATUS_PRESENSI_SISWA', 'I')->count();
        $alpha = $items->where('STATUS_PRESENSI_SISWA', 'A')->count();

        return response()->json([
            'message' => 'Rekap presensi global siswa berhasil diambil',
            'data' => [
                'id_siswa_kelas' => $siswaKelas->ID_SISWA_KELAS,
                'nisn' => $user->NISN_SISWA,
                'nama_siswa' => $user->NAMA_SISWA_TETAP,
                'total_presensi' => $total,
                'jumlah_hadir' => $hadir,
                'jumlah_sakit' => $sakit,
                'jumlah_izin' => $izin,
                'jumlah_alpha' => $alpha,
                'persentase_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 2) : 0,
            ],
        ]);
    }

    // Menampilkan detail kehadiran per mapel untuk siswa yang sedang login.
    public function detailPerMapelCurrentSiswa(Request $request)
    {
        /** @var MstSiswa|null $user */
        $user = $request->user();

        if (! $user instanceof MstSiswa) {
            return response()->json([
                'message' => 'User siswa tidak ditemukan.',
                'data' => [],
            ], 403);
        }

        $request->validate([
            'nama_mapel' => 'nullable|string',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $siswaKelas = $this->resolveActiveSiswaKelas($user);

        if (! $siswaKelas) {
            return response()->json([
                'message' => 'Data kelas siswa belum terdaftar.',
                'data' => [],
            ], 404);
        }

        $query = PresensiSiswa::with(['siswaKelas.siswa', 'jadwal.mapel'])
            ->where('ID_SISWA_KELAS', $siswaKelas->ID_SISWA_KELAS);

        if ($request->filled('nama_mapel')) {
            $query->whereHas('jadwal.mapel', function ($q) use ($request) {
                $q->where('NAMA_MAPEL', 'like', '%' . $request->nama_mapel . '%');
            });
        }

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->whereBetween('TGL_JADWAL', [$request->tanggal_mulai, $request->tanggal_selesai]);
            });
        }

        $data = $query->get()
            ->groupBy(function ($item) {
                return (optional($item->jadwal)->KODE_MAPEL ?? '-') . '|' . (optional(optional($item->jadwal)->mapel)->NAMA_MAPEL ?? '-');
            })
            ->map(function ($items, $key) {
                [$kodeMapel, $namaMapel] = explode('|', $key);
                $total = $items->count();
                $hadir = $items->where('STATUS_PRESENSI_SISWA', 'H')->count();

                return [
                    'kode_mapel' => $kodeMapel,
                    'nama_mapel' => $namaMapel,
                    'total_pertemuan' => $total,
                    'hadir' => $hadir,
                    'sakit' => $items->where('STATUS_PRESENSI_SISWA', 'S')->count(),
                    'izin' => $items->where('STATUS_PRESENSI_SISWA', 'I')->count(),
                    'alpha' => $items->where('STATUS_PRESENSI_SISWA', 'A')->count(),
                    'persentase_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 2) : 0,
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Detail kehadiran per mapel berhasil diambil',
            'data' => $data,
        ]);
    }

    public function exportRekapKelasSemester(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'required|integer|exists:ref_ta,KODE_TA',
        ]);

        $data = $this->buildPresensiKelasSemester($request);
        $filename = 'rekap_presensi_kelas_' . $data['kelas']['kode_kelas'] . '_' . $data['tahun_ajaran']['semester'] . '_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new PresensiKelasSemesterExport(collect($data['rekap'])), $filename);
    }
    // Memetakan satu baris presensi ke format respons API yang konsisten.
    private function mapPresensiRow(PresensiSiswa $item): array
    {
        return [
            'id_presensi_siswa' => $item->ID_PRESENSI_SISWA,
            'id_siswa_kelas' => $item->ID_SISWA_KELAS,
            'id_tr_jadwal' => $item->ID_TR_JADWAL,
            'nisn' => optional(optional($item->siswaKelas)->siswa)->NISN_SISWA,
            'nama' => optional(optional($item->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
            'status' => $item->STATUS_PRESENSI_SISWA,
            'status_label' => $item->statusLabel(),
            'kode_mapel' => optional($item->jadwal)->KODE_MAPEL,
            'nama_mapel' => optional(optional($item->jadwal)->mapel)->NAMA_MAPEL,
            'tanggal_jadwal' => optional($item->jadwal)->TGL_JADWAL,
            'id_kelas' => optional($item->jadwal)->ID_KELAS,
        ];
    }

    private function mapStatusLabel(?string $status): ?string
    {
        return match (strtoupper((string) $status)) {
            'H' => 'Hadir',
            'S' => 'Sakit',
            'I' => 'Izin',
            'A' => 'Alpha',
            default => null,
        };
    }

    private function buildPresensiKelasSemester(Request $request): array
    {
        $tahunAjaran = RefTa::query()->findOrFail($request->kode_ta);
        $kelas = MstKelas::query()->findOrFail($request->id_kelas);

        $rows = PresensiSiswa::with(['siswaKelas.siswa', 'siswaKelas.kelas', 'jadwal'])
            ->whereHas('siswaKelas', function ($q) use ($request) {
                $q->where('ID_KELAS', $request->id_kelas)
                    ->where('KODE_TA', $request->kode_ta);
            })
            ->orderBy('ID_SISWA_KELAS')
            ->get()
            ->groupBy('ID_SISWA_KELAS')
            ->map(function ($items) use ($tahunAjaran, $kelas) {
                $first = $items->first();
                $hadir = $items->where('STATUS_PRESENSI_SISWA', 'H')->count();
                $sakit = $items->where('STATUS_PRESENSI_SISWA', 'S')->count();
                $izin = $items->where('STATUS_PRESENSI_SISWA', 'I')->count();
                $alpha = $items->where('STATUS_PRESENSI_SISWA', 'A')->count();
                $total = $items->count();

                return [
                    'id_siswa_kelas' => (int) $first->ID_SISWA_KELAS,
                    'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
                    'nama_siswa' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                    'kode_kelas' => $kelas->KODE_KELAS,
                    'tahun_ajaran' => $tahunAjaran->TA,
                    'semester' => $tahunAjaran->SEMESTER,
                    'hadir' => $hadir,
                    'sakit' => $sakit,
                    'izin' => $izin,
                    'alpha' => $alpha,
                    'total_presensi' => $total,
                    'persentase_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 2) : 0,
                ];
            })
            ->values()
            ->all();

        return [
            'kelas' => [
                'id_kelas' => (int) $kelas->ID_KELAS,
                'kode_kelas' => $kelas->KODE_KELAS,
            ],
            'tahun_ajaran' => [
                'kode_ta' => (int) $tahunAjaran->KODE_TA,
                'ta' => $tahunAjaran->TA,
                'semester' => $tahunAjaran->SEMESTER,
            ],
            'rekap' => $rows,
        ];
    }

    private function resolveActiveSiswaKelas(MstSiswa $user): ?SiswaKelas
    {
        $currentTa = RefTa::query()
            ->where('IS_CURRENT', 1)
            ->value('KODE_TA');

        $query = SiswaKelas::query()
            ->where('ID_SISWA_TETAP', $user->ID_SISWA_TETAP);

        if ($currentTa) {
            $active = (clone $query)
                ->where('KODE_TA', $currentTa)
                ->first();

            if ($active) {
                return $active;
            }
        }

        return $query
            ->orderByDesc('KODE_TA')
            ->orderByDesc('ID_SISWA_KELAS')
            ->first();
    }

    private function getAuthenticatedKaryawan(Request $request): Karyawan
    {
        $user = $request->user();

        if (!$user instanceof Karyawan) {
            throw new AuthorizationException('Akses presensi hanya tersedia untuk guru mapel.');
        }

        return $user;
    }

    private function getAuthenticatedSiswa(Request $request): MstSiswa
    {
        $user = $request->user();

        if (!$user instanceof MstSiswa) {
            throw new AuthorizationException('Akses ini hanya tersedia untuk siswa atau orang tua siswa.');
        }

        return $user;
    }

    private function getAuthorizedMapelCodes(Request $request): array
    {
        $user = $this->getAuthenticatedKaryawan($request);

        $mapelCodes = $user->guruMapel()
            ->whereNotNull('KODE_MAPEL')
            ->pluck('KODE_MAPEL');

        if ($mapelCodes->isEmpty()) {
            $mapelCodes = $user->jadwal()
                ->whereNotNull('KODE_MAPEL')
                ->distinct()
                ->pluck('KODE_MAPEL');
        }

        $mapelCodes = $mapelCodes
            ->filter()
            ->map(fn ($kode) => trim((string) $kode))
            ->unique()
            ->values()
            ->all();

        if (empty($mapelCodes)) {
            throw new AuthorizationException('Guru belum memiliki mapel yang terdaftar.');
        }

        return $mapelCodes;
    }

    private function getAuthorizedTeachingClassIds(Request $request, ?string $kodeMapel = null): array
    {
        $user = $this->getAuthenticatedKaryawan($request);

        $query = $user->jadwal()->whereNotNull('ID_KELAS');

        if ($kodeMapel !== null) {
            $query->where('KODE_MAPEL', trim($kodeMapel));
        }

        $kelasIds = $query->distinct()
            ->pluck('ID_KELAS')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($kelasIds)) {
            throw new AuthorizationException('Guru belum memiliki kelas ajar yang terdaftar.');
        }

        return $kelasIds;
    }

    private function getAuthorizedJadwalQuery(Request $request)
    {
        $user = $this->getAuthenticatedKaryawan($request);

        return TrJadwal::query()
            ->where('NIP_KARYAWAN', $user->NIP_KARYAWAN)
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request));
    }

    private function ensureGuruCanAccessMapel(Request $request, string $kodeMapel): void
    {
        if (!in_array(trim($kodeMapel), $this->getAuthorizedMapelCodes($request), true)) {
            throw new AuthorizationException('Guru tidak memiliki akses ke mapel ini.');
        }
    }

    private function ensureGuruCanAccessClass(Request $request, int $idKelas, ?string $kodeMapel = null): void
    {
        if (!in_array($idKelas, $this->getAuthorizedTeachingClassIds($request, $kodeMapel), true)) {
            throw new AuthorizationException('Guru tidak memiliki akses ke kelas ini.');
        }
    }

    private function ensureGuruCanAccessJadwal(Request $request, int $idTrJadwal): TrJadwal
    {
        $jadwal = TrJadwal::with(['mapel', 'guru'])->findOrFail($idTrJadwal);
        $user = $this->getAuthenticatedKaryawan($request);

        $this->ensureGuruCanAccessMapel($request, (string) $jadwal->KODE_MAPEL);

        if ((string) $jadwal->NIP_KARYAWAN !== (string) $user->NIP_KARYAWAN) {
            throw new AuthorizationException('Guru tidak memiliki akses ke jadwal ini.');
        }

        if (!is_null($jadwal->ID_KELAS)) {
            $this->ensureGuruCanAccessClass($request, (int) $jadwal->ID_KELAS, (string) $jadwal->KODE_MAPEL);
        }

        return $jadwal;
    }

    private function ensureStudentBelongsToJadwalClass(int $idSiswaKelas, TrJadwal $jadwal): void
    {
        $siswaKelas = SiswaKelas::query()
            ->select(['ID_SISWA_KELAS', 'ID_KELAS'])
            ->findOrFail($idSiswaKelas);

        if ((int) $siswaKelas->ID_KELAS !== (int) $jadwal->ID_KELAS) {
            throw new AuthorizationException('Siswa tidak berada pada kelas jadwal yang dipilih.');
        }
    }
}
