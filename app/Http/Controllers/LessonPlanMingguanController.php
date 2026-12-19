<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\MstArahTujuanPembelajaran;
use App\Models\MstKelas;
use App\Models\MstSiswa;
use App\Models\TrLessonPlan;
use App\Models\TrJadwal;
use App\Support\ResolvesUserContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LessonPlanMingguanController extends Controller
{
    use ResolvesUserContext;

    public function atpOptions(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        /** @var Karyawan $user */
        $user = $request->user();

        $query = MstArahTujuanPembelajaran::with(['guruMapel.mapel', 'tujuanPembelajaran'])
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereHas('guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            });

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('DESKRIPSI_ATP', 'like', "%{$search}%")
                    ->orWhereHas('guruMapel.mapel', fn ($sub) => $sub->where('NAMA_MAPEL', 'like', "%{$search}%"))
                    ->orWhereHas('tujuanPembelajaran', fn ($sub) => $sub->where('DESKRIPSI_TUJUAN_PEMB', 'like', "%{$search}%"));
            });
        }

        $data = $query->orderBy('ID_ATP')
            ->get()
            ->map(function (MstArahTujuanPembelajaran $item) {
                return [
                    'id_atp' => $item->ID_ATP,
                    'deskripsi_atp' => $item->DESKRIPSI_ATP,
                    'kode_mapel' => optional($item->guruMapel)->KODE_MAPEL,
                    'nama_mapel' => optional(optional($item->guruMapel)->mapel)->NAMA_MAPEL,
                    'deskripsi_tujuan_pemb' => optional($item->tujuanPembelajaran)->DESKRIPSI_TUJUAN_PEMB,
                    'label' => 'ATP #' . $item->ID_ATP . ' - ' . (optional(optional($item->guruMapel)->mapel)->NAMA_MAPEL ?? '-') . ' - ' . $item->DESKRIPSI_ATP,
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Daftar ATP guru berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function kelasOptions(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        /** @var Karyawan $user */
        $user = $request->user();
        $authorizedClassIds = $this->getAuthorizedTeachingClassIds($user);

        $query = MstKelas::query();

        if (! empty($authorizedClassIds)) {
            $query->whereIn('ID_KELAS', $authorizedClassIds);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('KODE_KELAS', 'like', "%{$search}%");
        }

        $data = $query->orderBy('KODE_KELAS')
            ->get()
            ->map(function (MstKelas $item) {
                return [
                    'id_kelas' => $item->ID_KELAS,
                    'kode_kelas' => $item->KODE_KELAS,
                    'label' => $item->KODE_KELAS,
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Daftar kelas berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function validatorOptions(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $query = $this->getValidatorQuery();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('NIP_KARYAWAN', 'like', "%{$search}%")
                    ->orWhere('NAMA_KARYAWAN', 'like', "%{$search}%")
                    ->orWhere('JABATAN_FUNGSIONAL', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('NAMA_KARYAWAN')
            ->limit(50)
            ->get()
            ->map(function (Karyawan $item) {
                return [
                    'nip_karyawan' => $item->NIP_KARYAWAN,
                    'nama_karyawan' => $item->NAMA_KARYAWAN,
                    'jabatan_fungsional' => $item->JABATAN_FUNGSIONAL,
                    'label' => $item->NIP_KARYAWAN . ' - ' . $item->NAMA_KARYAWAN,
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Daftar validator berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function notifications(Request $request)
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        /** @var Karyawan $user */
        $user = $request->user();
        $roles = $this->getRoles($user);
        $limit = (int) ($request->input('limit', 10));

        $query = TrLessonPlan::with(['atp.guruMapel.guru', 'mapel', 'kelas', 'validator'])
            ->whereNotNull('STATUS_LESSON_PLAN')
            ->where('STATUS_LESSON_PLAN', '!=', 'Draft');

        if (in_array('guru', $roles, true) && !in_array('kepsek', $roles, true) && !in_array('waka', $roles, true)) {
            $query->whereHas('atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            });
        }

        $data = $query->orderByDesc('ID_LESSON_PLAN')
            ->limit($limit)
            ->get()
            ->map(fn (TrLessonPlan $item) => $this->transformNotificationItem($item))
            ->values();

        return response()->json([
            'message' => 'Notifikasi lesson plan berhasil diambil.',
            'data' => $data,
        ]);
    }
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'id_kelas' => 'nullable|integer|exists:mst_kelas,ID_KELAS',
            'status' => 'nullable|string|max:100',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        /** @var Karyawan $user */
        $user = $request->user();
        $authorizedClassIds = $this->getAuthorizedTeachingClassIds($user);

        $query = TrLessonPlan::with(['atp.guruMapel.guru', 'atp.tujuanPembelajaran', 'mapel', 'kelas', 'validator'])
            ->whereHas('atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            });

        if (! empty($authorizedClassIds)) {
            $query->whereIn('ID_KELAS', $authorizedClassIds);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('MATERI_PELAJARAN', 'like', "%{$search}%")
                    ->orWhere('STATUS_LESSON_PLAN', 'like', "%{$search}%")
                    ->orWhereHas('mapel', fn ($sub) => $sub->where('NAMA_MAPEL', 'like', "%{$search}%"))
                    ->orWhereHas('kelas', fn ($sub) => $sub->where('KODE_KELAS', 'like', "%{$search}%"))
                    ->orWhereHas('atp', fn ($sub) => $sub->where('DESKRIPSI_ATP', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('id_kelas')) {
            $query->where('ID_KELAS', $request->id_kelas);
        }

        if ($request->filled('status')) {
            $query->where('STATUS_LESSON_PLAN', $request->status);
        }

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query
                ->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $request->tanggal_selesai)
                ->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_mulai')) {
            $query->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_selesai')) {
            $query->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $request->tanggal_selesai);
        }

        $data = $query->orderByDesc('TGL_MULAI_LESSON_PLAN')
            ->orderByDesc('ID_LESSON_PLAN')
            ->get()
            ->map(fn (TrLessonPlan $item) => $this->transformItem($item))
            ->values();

        return response()->json([
            'message' => 'Daftar lesson plan mingguan berhasil diambil.',
            'data' => $data,
        ]);
    }

    // Membuat lesson plan mingguan baru.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_atp' => 'required|integer|exists:mst_arah_tujuan_pembelajaran,ID_ATP',
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'tgl_mulai_lesson_plan' => 'required|date',
            'tgl_selesai_lesson_plan' => 'required|date|after_or_equal:tgl_mulai_lesson_plan',
            'materi_pelajaran' => 'required|string|max:255',
            'status_lesson_plan' => 'nullable|string|max:100',
            'nip_validator_lesson_plan' => 'nullable|string|exists:mst_karyawan,NIP_KARYAWAN',
        ]);

        /** @var Karyawan $user */
        $user = $request->user();

        $atp = $this->getOwnedAtp($validated['id_atp'], $user);
        if (! $atp) {
            return response()->json([
                'message' => 'ATP tidak ditemukan atau bukan milik guru yang sedang login.',
            ], 403);
        }

        if (! $this->isAuthorizedClassForUser($user, (int) $validated['id_kelas'], (string) $atp->guruMapel->KODE_MAPEL)) {
            return response()->json([
                'message' => 'Kelas tidak termasuk dalam cakupan ajar guru yang sedang login.',
            ], 403);
        }

        $item = TrLessonPlan::create([
            'ID_ATP' => $atp->ID_ATP,
            'KODE_MAPEL' => $atp->guruMapel->KODE_MAPEL,
            'ID_KELAS' => $validated['id_kelas'],
            'TGL_MULAI_LESSON_PLAN' => $validated['tgl_mulai_lesson_plan'],
            'TGL_SELESAI_LESSON_PLAN' => $validated['tgl_selesai_lesson_plan'],
            'MATERI_PELAJARAN' => $validated['materi_pelajaran'],
            'STATUS_LESSON_PLAN' => $validated['status_lesson_plan'] ?? 'Draft',
            'NIP_VALIDATOR_LESSON_PLAN' => $validated['nip_validator_lesson_plan'] ?? null,
        ]);

        return response()->json([
            'message' => 'Lesson plan mingguan berhasil ditambahkan.',
            'data' => $this->transformItem($item->load(['atp.guruMapel.guru', 'atp.tujuanPembelajaran', 'mapel', 'kelas', 'validator'])),
        ], 201);
    }

    // Mengubah isi lesson plan mingguan yang dipilih.
    public function update(Request $request, int $id)
    {
        /** @var Karyawan $user */
        $user = $request->user();

        $item = TrLessonPlan::with(['atp.guruMapel'])->find($id);
        if (! $item || ! $this->isOwnedByUser($item, $user)) {
            return response()->json([
                'message' => 'Lesson plan mingguan tidak ditemukan atau tidak dapat diakses.',
            ], 404);
        }

        $validated = $request->validate([
            'id_atp' => 'sometimes|integer|exists:mst_arah_tujuan_pembelajaran,ID_ATP',
            'id_kelas' => 'sometimes|integer|exists:mst_kelas,ID_KELAS',
            'tgl_mulai_lesson_plan' => 'sometimes|date',
            'tgl_selesai_lesson_plan' => 'sometimes|date',
            'materi_pelajaran' => 'sometimes|string|max:255',
            'status_lesson_plan' => 'sometimes|string|max:100',
            'nip_validator_lesson_plan' => 'sometimes|nullable|string|exists:mst_karyawan,NIP_KARYAWAN',
        ]);

        if (isset($validated['id_atp'])) {
            $atp = $this->getOwnedAtp($validated['id_atp'], $user);
            if (! $atp) {
                return response()->json([
                    'message' => 'ATP tidak ditemukan atau bukan milik guru yang sedang login.',
                ], 403);
            }

            $item->ID_ATP = $atp->ID_ATP;
            $item->KODE_MAPEL = $atp->guruMapel->KODE_MAPEL;

            if (
                ! isset($validated['id_kelas'])
                && ! $this->isAuthorizedClassForUser($user, (int) $item->ID_KELAS, (string) $item->KODE_MAPEL)
            ) {
                return response()->json([
                    'message' => 'Kelas lesson plan saat ini tidak termasuk dalam cakupan ajar untuk ATP yang dipilih.',
                ], 403);
            }
        }

        if (isset($validated['id_kelas'])) {
            $kodeMapel = isset($validated['id_atp'])
                ? (string) $item->KODE_MAPEL
                : (string) $item->KODE_MAPEL;

            if (! $this->isAuthorizedClassForUser($user, (int) $validated['id_kelas'], $kodeMapel)) {
                return response()->json([
                    'message' => 'Kelas tidak termasuk dalam cakupan ajar guru yang sedang login.',
                ], 403);
            }

            $item->ID_KELAS = $validated['id_kelas'];
        }

        if (isset($validated['tgl_mulai_lesson_plan'])) {
            $item->TGL_MULAI_LESSON_PLAN = $validated['tgl_mulai_lesson_plan'];
        }

        if (isset($validated['tgl_selesai_lesson_plan'])) {
            $item->TGL_SELESAI_LESSON_PLAN = $validated['tgl_selesai_lesson_plan'];
        }

        if (
            ! empty($item->TGL_MULAI_LESSON_PLAN)
            && ! empty($item->TGL_SELESAI_LESSON_PLAN)
            && $item->TGL_SELESAI_LESSON_PLAN < $item->TGL_MULAI_LESSON_PLAN
        ) {
            return response()->json([
                'message' => 'Tanggal selesai lesson plan tidak boleh lebih awal dari tanggal mulai.',
            ], 422);
        }

        if (isset($validated['materi_pelajaran'])) {
            $item->MATERI_PELAJARAN = $validated['materi_pelajaran'];
        }

        if (isset($validated['status_lesson_plan'])) {
            $item->STATUS_LESSON_PLAN = $validated['status_lesson_plan'];
        }

        if (array_key_exists('nip_validator_lesson_plan', $validated)) {
            $item->NIP_VALIDATOR_LESSON_PLAN = $validated['nip_validator_lesson_plan'];
        }

        $item->save();

        return response()->json([
            'message' => 'Lesson plan mingguan berhasil diperbarui.',
            'data' => $this->transformItem($item->load(['atp.guruMapel.guru', 'atp.tujuanPembelajaran', 'mapel', 'kelas', 'validator'])),
        ]);
    }

    // Menghapus lesson plan mingguan yang dipilih.
    public function destroy(Request $request, int $id)
    {
        /** @var Karyawan $user */
        $user = $request->user();

        $item = TrLessonPlan::with(['atp.guruMapel'])->find($id);
        if (! $item || ! $this->isOwnedByUser($item, $user)) {
            return response()->json([
                'message' => 'Lesson plan mingguan tidak ditemukan atau tidak dapat diakses.',
            ], 404);
        }

        try {
            $item->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Lesson plan mingguan tidak dapat dihapus karena masih digunakan pada data lain.',
            ], 422);
        }

        return response()->json([
            'message' => 'Lesson plan mingguan berhasil dihapus.',
        ]);
    }

    // ─── Kepsek: Daftar semua lesson plan untuk divalidasi ────────────────
    public function kepsekIndex(Request $request)
    {
        $request->validate([
            'search'          => 'nullable|string|max:100',
            'id_kelas'        => 'nullable|integer|exists:mst_kelas,ID_KELAS',
            'status'          => 'nullable|string|max:100',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'kode_mapel'      => 'nullable|string|max:20',
        ]);

        $query = TrLessonPlan::with(['atp.guruMapel.guru', 'atp.tujuanPembelajaran', 'mapel', 'kelas', 'validator']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('MATERI_PELAJARAN', 'like', "%{$search}%")
                    ->orWhere('STATUS_LESSON_PLAN', 'like', "%{$search}%")
                    ->orWhereHas('mapel', fn ($s) => $s->where('NAMA_MAPEL', 'like', "%{$search}%"))
                    ->orWhereHas('kelas', fn ($s) => $s->where('KODE_KELAS', 'like', "%{$search}%"))
                    ->orWhereHas('atp.guruMapel.guru', fn ($s) => $s->where('NAMA_KARYAWAN', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('id_kelas')) {
            $query->where('ID_KELAS', $request->id_kelas);
        }

        if ($request->filled('status')) {
            $query->where('STATUS_LESSON_PLAN', $request->status);
        }

        if ($request->filled('kode_mapel')) {
            $query->where('KODE_MAPEL', $request->kode_mapel);
        }

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $request->tanggal_selesai)
                ->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_mulai')) {
            $query->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_selesai')) {
            $query->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $request->tanggal_selesai);
        }

        $data = $query->orderByDesc('TGL_MULAI_LESSON_PLAN')
            ->orderByDesc('ID_LESSON_PLAN')
            ->get()
            ->map(fn (TrLessonPlan $item) => $this->transformItem($item))
            ->values();

        return response()->json([
            'message' => 'Daftar lesson plan berhasil diambil.',
            'data'    => $data,
        ]);
    }

    // ─── Kepsek: Validasi (ubah status) lesson plan ───────────────────────
    public function validateLessonPlan(Request $request, int $id)
    {
        $validated = $request->validate([
            'status_lesson_plan' => 'required|string|in:Diajukan,Disetujui,Ditolak',
        ]);

        $item = TrLessonPlan::find($id);
        if (! $item) {
            return response()->json(['message' => 'Lesson plan tidak ditemukan.'], 404);
        }

        $item->STATUS_LESSON_PLAN = $validated['status_lesson_plan'];
        $item->save();

        return response()->json([
            'message' => 'Status lesson plan berhasil diperbarui.',
            'data'    => $this->transformItem($item->load(['atp.guruMapel.guru', 'atp.tujuanPembelajaran', 'mapel', 'kelas', 'validator'])),
        ]);
    }

    // ─── Rekap PDF semua lesson plan tervalidasi ──────────────────────────
    public function rekapPdf(Request $request)
    {
        $request->validate([
            'kode_mapel'      => 'nullable|string|max:20',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $query = TrLessonPlan::with(['atp.guruMapel.guru', 'mapel', 'kelas', 'validator'])
            ->where('STATUS_LESSON_PLAN', 'Disetujui');

        if ($request->filled('kode_mapel')) {
            $query->where('KODE_MAPEL', $request->kode_mapel);
        }

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $request->tanggal_selesai)
                ->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_mulai')) {
            $query->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_selesai')) {
            $query->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $request->tanggal_selesai);
        }

        $lessonPlans = $query->orderBy('KODE_MAPEL')
            ->orderBy('TGL_MULAI_LESSON_PLAN')
            ->get()
            ->map(fn (TrLessonPlan $item) => $this->transformItem($item))
            ->values();

        $pdf = Pdf::loadView('pdf.rekap-lesson-plan', [
            'lessonPlans'   => $lessonPlans,
            'generatedAt'   => now()->format('d/m/Y H:i'),
            'filterMapel'   => $request->input('kode_mapel', 'Semua'),
        ])->setPaper('a4', 'landscape');

        $filename = 'rekap_lesson_plan_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }

    // ─── Siswa: Daftar lesson plan tervalidasi ────────────────────────────
    public function siswaIndex(Request $request)
    {
        $request->validate([
            'kode_mapel'    => 'nullable|string|max:20',
            'bulan'         => 'nullable|integer|min:1|max:12',
            'tahun'         => 'nullable|integer|min:2000|max:2100',
            'minggu_mulai'  => 'nullable|date',
            'minggu_selesai'=> 'nullable|date|after_or_equal:minggu_mulai',
        ]);

        /** @var MstSiswa $user */
        $user = $request->user();

        // Ambil ID kelas yang dimiliki siswa
        $kelasIds = $user->kelas()->pluck('mst_kelas.ID_KELAS')->toArray();

        $query = TrLessonPlan::with(['atp.guruMapel.guru', 'mapel', 'kelas', 'validator'])
            ->where('STATUS_LESSON_PLAN', 'Disetujui');

        if (! empty($kelasIds)) {
            $query->whereIn('ID_KELAS', $kelasIds);
        }

        if ($request->filled('kode_mapel')) {
            $query->where('KODE_MAPEL', $request->kode_mapel);
        }

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('TGL_MULAI_LESSON_PLAN', $request->bulan)
                ->whereYear('TGL_MULAI_LESSON_PLAN', $request->tahun);
        } elseif ($request->filled('minggu_mulai') && $request->filled('minggu_selesai')) {
            $query->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $request->minggu_selesai)
                ->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $request->minggu_mulai);
        }

        $data = $query->orderByDesc('TGL_MULAI_LESSON_PLAN')
            ->get()
            ->map(fn (TrLessonPlan $item) => $this->transformItem($item))
            ->values();

        return response()->json([
            'message' => 'Daftar lesson plan berhasil diambil.',
            'data'    => $data,
        ]);
    }

    private function getOwnedAtp(int $idAtp, Karyawan $user): ?MstArahTujuanPembelajaran
    {
        return MstArahTujuanPembelajaran::with('guruMapel')
            ->where('ID_ATP', $idAtp)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereHas('guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            })
            ->first();
    }

    private function getAuthorizedTeachingClassIds(Karyawan $user, ?string $kodeMapel = null): array
    {
        $query = TrJadwal::query()
            ->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);

        if ($kodeMapel !== null && $kodeMapel !== '') {
            $query->where('KODE_MAPEL', $kodeMapel);
        }

        return $query->whereNotNull('ID_KELAS')
            ->pluck('ID_KELAS')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    private function isAuthorizedClassForUser(Karyawan $user, int $idKelas, ?string $kodeMapel = null): bool
    {
        return in_array($idKelas, $this->getAuthorizedTeachingClassIds($user, $kodeMapel), true);
    }

    private function getValidatorQuery()
    {
        return Karyawan::query()
            ->where(function ($q) {
                $q->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0);
            })
            ->where(function ($q) {
                $q->where('JABATAN_FUNGSIONAL', 'like', '%kepala sekolah%')
                    ->orWhere('JABATAN_FUNGSIONAL', 'like', '%kepsek%')
                    ->orWhere('JABATAN_FUNGSIONAL', 'like', '%waka%')
                    ->orWhere('JABATAN_FUNGSIONAL', 'like', '%wakasek%');
            });
    }

    private function isOwnedByUser(TrLessonPlan $item, Karyawan $user): bool
    {
        return optional(optional($item->atp)->guruMapel)->NIP_KARYAWAN === $user->NIP_KARYAWAN;
    }

    private function transformItem(TrLessonPlan $item): array
    {
        return [
            'id_lesson_plan' => $item->ID_LESSON_PLAN,
            'id_atp' => $item->ID_ATP,
            'deskripsi_atp' => optional($item->atp)->DESKRIPSI_ATP,
            'id_kelas' => $item->ID_KELAS,
            'kode_kelas' => optional($item->kelas)->KODE_KELAS,
            'kode_mapel' => $item->KODE_MAPEL,
            'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
            'tgl_mulai_lesson_plan' => $item->TGL_MULAI_LESSON_PLAN,
            'tgl_selesai_lesson_plan' => $item->TGL_SELESAI_LESSON_PLAN,
            'materi_pelajaran' => $item->MATERI_PELAJARAN,
            'status_lesson_plan' => $item->STATUS_LESSON_PLAN,
            'nip_validator_lesson_plan' => $item->NIP_VALIDATOR_LESSON_PLAN,
            'nama_validator' => optional($item->validator)->NAMA_KARYAWAN,
            'nip_guru' => optional(optional($item->atp)->guruMapel)->NIP_KARYAWAN,
            'nama_guru' => optional(optional(optional($item->atp)->guruMapel)->guru)->NAMA_KARYAWAN,
        ];
    }

    private function transformNotificationItem(TrLessonPlan $item): array
    {
        $base = $this->transformItem($item);

        return array_merge($base, [
            'notification_type' => 'lesson_plan_status',
            'notification_title' => 'Notifikasi Lesson Plan Baru',
            'notification_message' => $this->buildNotificationMessage($item),
            'trigger_otomatis' => true,
        ]);
    }

    private function buildNotificationMessage(TrLessonPlan $item): string
    {
        $status = trim((string) $item->STATUS_LESSON_PLAN);
        $kelas = optional($item->kelas)->KODE_KELAS ?? '-';
        $mapel = optional($item->mapel)->NAMA_MAPEL ?? $item->KODE_MAPEL ?? '-';

        return 'Status lesson plan ' . $mapel . ' kelas ' . $kelas . ' saat ini: ' . ($status !== '' ? $status : '-');
    }
}
