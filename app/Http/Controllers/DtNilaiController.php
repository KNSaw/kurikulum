<?php

namespace App\Http\Controllers;

use App\Exports\NilaiKelasSemesterExport;
use App\Http\Controllers\Controller;
use App\Models\DtNilai;
use App\Models\Karyawan;
use App\Models\MstKelas;
use App\Models\RefTa;
use App\Models\SiswaKelas;
use App\Models\TrRapor;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class DtNilaiController extends Controller
{
    private array $jenisNilaiPrd = [
        'Harian',
        'PTS',
        'Assessment',
        'Praktik',
        'Nilai Akhir',
    ];

    // Menampilkan daftar nilai siswa untuk mapel yang diajar guru, lengkap dengan filter kelas dan pencarian.
    public function index(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'nullable|string|max:10',
            'jenis_nilai' => 'nullable|string|max:100',
            'id_kelas' => 'nullable|integer|exists:mst_kelas,ID_KELAS',
            'id_siswa_kelas' => 'nullable|integer|exists:siswa_kelas,ID_SISWA_KELAS',
            'kode_ta' => 'nullable|integer',
            'search' => 'nullable|string',
            'sort_by' => 'nullable|string|in:nilai_tertinggi,nilai_terendah,terbaru',
        ]);

        $authorizedMapelCodes = $this->getAuthorizedMapelCodes($request);

        $query = DtNilai::with([
            'mapel',
            'siswaKelas.siswa',
            'siswaKelas.kelas',
        ])->whereIn('KODE_MAPEL', $authorizedMapelCodes);

        if ($request->filled('kode_mapel')) {
            $query->where('KODE_MAPEL', $request->kode_mapel);
        }

        if ($request->filled('jenis_nilai') && strtolower($request->jenis_nilai) !== 'semua') {
            $query->where('JENIS_NILAI', $request->jenis_nilai);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('siswaKelas.siswa', function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                  ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });
        }

        if ($request->filled('id_kelas')) {
            $query->whereHas('siswaKelas', fn ($q) => $q->where('ID_KELAS', $request->id_kelas));
        }

        if ($request->filled('id_siswa_kelas')) {
            $query->where('ID_SISWA_KELAS', $request->id_siswa_kelas);
        }

        if ($request->filled('kode_ta')) {
            $query->whereHas('siswaKelas', fn ($q) => $q->where('KODE_TA', $request->kode_ta));
        }

        if ($request->sort_by === 'nilai_tertinggi') {
            $query->orderByDesc('NILAI_KOMPONEN');
        } elseif ($request->sort_by === 'nilai_terendah') {
            $query->orderBy('NILAI_KOMPONEN');
        } else {
            $query->orderByDesc('ID_DT_NILAI');
        }

        $data = $query->get()->map(function ($item) {
            return [
                'id_dt_nilai' => $item->ID_DT_NILAI,
                'id_siswa_kelas' => $item->ID_SISWA_KELAS,
                'nisn' => optional(optional($item->siswaKelas)->siswa)->NISN_SISWA,
                'nama' => optional(optional($item->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                'id_kelas' => optional($item->siswaKelas)->ID_KELAS,
                'kode_kelas' => optional(optional($item->siswaKelas)->kelas)->KODE_KELAS,
                'kode_ta' => optional($item->siswaKelas)->KODE_TA,
                'kode_mapel' => $item->KODE_MAPEL,
                'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
                'jenis_nilai' => $item->JENIS_NILAI,
                'nilai_komponen' => $item->NILAI_KOMPONEN,
                'status_ketuntasan' => $item->hitungStatusKetuntasan(),
            ];
        });

        return response()->json([
            'message' => 'Data nilai berhasil diambil',
            'data' => $data,
        ]);
    }

    // Menyimpan satu data nilai komponen siswa untuk mapel dan kelas yang memang diajar guru.
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa_kelas' => 'required|integer|exists:siswa_kelas,ID_SISWA_KELAS',
            'kode_mapel' => 'required|string|max:10|exists:mst_mapel,KODE_MAPEL',
            'jenis_nilai' => ['required', Rule::in($this->jenisNilaiPrd)],
            'nilai_komponen' => 'required|numeric|min:0|max:100',
        ]);

        $this->ensureGuruCanAccessMapel($request, $request->kode_mapel);
        $this->ensureGuruCanAccessStudentClass($request, $request->kode_mapel, $request->id_siswa_kelas);

        $isDuplicate = DtNilai::where('ID_SISWA_KELAS', $request->id_siswa_kelas)
            ->where('KODE_MAPEL', $request->kode_mapel)
            ->where('JENIS_NILAI', $request->jenis_nilai)
            ->exists();

        if ($isDuplicate) {
            return response()->json([
                'message' => 'Nilai dengan siswa, mapel, dan jenis nilai yang sama sudah ada',
            ], 422);
        }

        $nilai = DtNilai::create([
            'ID_SISWA_KELAS' => $request->id_siswa_kelas,
            'KODE_MAPEL' => $request->kode_mapel,
            'JENIS_NILAI' => $request->jenis_nilai,
            'NILAI_KOMPONEN' => $request->nilai_komponen,
        ]);

        $this->refreshNilaiAkhirAndRapor((int) $nilai->ID_SISWA_KELAS, (string) $nilai->KODE_MAPEL);

        return response()->json([
            'message' => 'Nilai berhasil disimpan',
            'data' => [
                'id_dt_nilai' => $nilai->ID_DT_NILAI,
                'status_ketuntasan' => $nilai->hitungStatusKetuntasan(),
            ],
        ], 201);
    }

    // Mengubah data nilai yang sudah ada selama guru masih punya akses ke mapel dan kelas siswa tersebut.
    public function update(Request $request, int $id)
    {
        $request->validate([
            'kode_mapel' => 'sometimes|string|max:10|exists:mst_mapel,KODE_MAPEL',
            'jenis_nilai' => ['sometimes', Rule::in($this->jenisNilaiPrd)],
            'nilai_komponen' => 'sometimes|numeric|min:0|max:100',
        ]);

        $nilai = DtNilai::findOrFail($id);
        $this->ensureGuruCanAccessMapel($request, $nilai->KODE_MAPEL);

        $targetMapel = $request->kode_mapel ?? $nilai->KODE_MAPEL;
        $targetJenis = $request->jenis_nilai ?? $nilai->JENIS_NILAI;

        $this->ensureGuruCanAccessMapel($request, $targetMapel);
        $this->ensureGuruCanAccessStudentClass($request, $targetMapel, $nilai->ID_SISWA_KELAS);

        $isDuplicate = DtNilai::where('ID_SISWA_KELAS', $nilai->ID_SISWA_KELAS)
            ->where('KODE_MAPEL', $targetMapel)
            ->where('JENIS_NILAI', $targetJenis)
            ->where('ID_DT_NILAI', '!=', $nilai->ID_DT_NILAI)
            ->exists();

        if ($isDuplicate) {
            return response()->json([
                'message' => 'Perubahan gagal karena kombinasi siswa, mapel, dan jenis nilai sudah digunakan',
            ], 422);
        }

        if ($request->filled('kode_mapel')) {
            $nilai->KODE_MAPEL = $request->kode_mapel;
        }

        if ($request->filled('jenis_nilai')) {
            $nilai->JENIS_NILAI = $request->jenis_nilai;
        }

        if ($request->filled('nilai_komponen')) {
            $nilai->NILAI_KOMPONEN = $request->nilai_komponen;
        }

        $nilai->save();

        $this->refreshNilaiAkhirAndRapor((int) $nilai->ID_SISWA_KELAS, (string) $nilai->KODE_MAPEL);

        return response()->json([
            'message' => 'Nilai berhasil diperbarui',
            'data' => [
                'id_dt_nilai' => $nilai->ID_DT_NILAI,
                'status_ketuntasan' => $nilai->hitungStatusKetuntasan(),
            ],
        ]);
    }

    // Menghapus satu data nilai yang berada dalam cakupan mapel dan kelas ajar guru.
    public function destroy(int $id)
    {
        $nilai = DtNilai::findOrFail($id);
        $this->ensureGuruCanAccessMapel(request(), $nilai->KODE_MAPEL);
        $this->ensureGuruCanAccessStudentClass(request(), $nilai->KODE_MAPEL, $nilai->ID_SISWA_KELAS);
        $idSiswaKelas = (int) $nilai->ID_SISWA_KELAS;
        $kodeMapel = (string) $nilai->KODE_MAPEL;
        $nilai->delete();

        $this->refreshNilaiAkhirAndRapor($idSiswaKelas, $kodeMapel);

        return response()->json([
            'message' => 'Data nilai berhasil dihapus',
        ]);
    }

    // Menampilkan ringkasan nilai untuk kebutuhan kartu statistik atau rekap cepat per kelas/mapel.
    public function summary(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'nullable|string|max:10',
            'jenis_nilai' => 'nullable|string|max:100',
            'id_kelas' => 'nullable|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'nullable|integer',
        ]);

        $query = DtNilai::query()
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request));

        if ($request->filled('kode_mapel')) {
            $query->where('KODE_MAPEL', $request->kode_mapel);
        }

        if ($request->filled('jenis_nilai') && strtolower($request->jenis_nilai) !== 'semua') {
            $query->where('JENIS_NILAI', $request->jenis_nilai);
        }

        if ($request->filled('id_kelas')) {
            $query->whereHas('siswaKelas', fn ($q) => $q->where('ID_KELAS', $request->id_kelas));
        }

        if ($request->filled('kode_ta')) {
            $query->whereHas('siswaKelas', fn ($q) => $q->where('KODE_TA', $request->kode_ta));
        }

        return response()->json([
            'message' => 'Summary nilai berhasil diambil',
            'data' => [
                'total_data' => (clone $query)->count(),
                'rata_rata_kelas' => round((clone $query)->avg('NILAI_KOMPONEN') ?? 0, 2),
                'perlu_remedial' => (clone $query)->get()->filter(
                    fn ($item) =>
                        $item->hitungStatusKetuntasan() !== 'Tuntas'
                        && $item->hitungStatusKetuntasan() !== 'Pengayaan'
                )->count(),
                'sudah_tersimpan' => (clone $query)->count(),
            ],
        ]);
    }

    // Menghitung nilai akhir dari komponen nilai lalu menyimpannya ke jenis nilai "Nilai Akhir".
    public function hitungNilaiAkhir(Request $request)
    {
        $request->validate([
            'id_siswa_kelas' => 'required|integer|exists:siswa_kelas,ID_SISWA_KELAS',
            'kode_mapel' => 'required|string|max:10|exists:mst_mapel,KODE_MAPEL',
        ]);

        $this->ensureGuruCanAccessMapel($request, $request->kode_mapel);
        $this->ensureGuruCanAccessStudentClass($request, $request->kode_mapel, $request->id_siswa_kelas);

        $items = DtNilai::where('ID_SISWA_KELAS', $request->id_siswa_kelas)
            ->where('KODE_MAPEL', $request->kode_mapel)
            ->whereIn('JENIS_NILAI', ['Harian', 'PTS', 'Assessment', 'Praktik'])
            ->get();

        if ($items->isEmpty()) {
            return response()->json([
                'message' => 'Nilai komponen belum tersedia untuk dihitung menjadi nilai akhir',
            ], 422);
        }

        $nilaiAkhir = round($items->avg('NILAI_KOMPONEN') ?? 0, 2);

        $record = DtNilai::where('ID_SISWA_KELAS', $request->id_siswa_kelas)
            ->where('KODE_MAPEL', $request->kode_mapel)
            ->where('JENIS_NILAI', 'Nilai Akhir')
            ->first();

        if ($record) {
            $record->NILAI_KOMPONEN = $nilaiAkhir;
            $record->save();
        } else {
            $record = DtNilai::create([
                'ID_SISWA_KELAS' => $request->id_siswa_kelas,
                'KODE_MAPEL' => $request->kode_mapel,
                'JENIS_NILAI' => 'Nilai Akhir',
                'NILAI_KOMPONEN' => $nilaiAkhir,
            ]);
        }

        $this->syncRaporWithNilaiAkhir((int) $record->ID_SISWA_KELAS, (string) $record->KODE_MAPEL);

        return response()->json([
            'message' => 'Nilai akhir berhasil dihitung',
            'data' => [
                'id_dt_nilai' => $record->ID_DT_NILAI,
                'id_siswa_kelas' => $record->ID_SISWA_KELAS,
                'kode_mapel' => $record->KODE_MAPEL,
                'jenis_nilai' => $record->JENIS_NILAI,
                'nilai_komponen' => $record->NILAI_KOMPONEN,
                'status_ketuntasan' => $record->hitungStatusKetuntasan(),
            ],
        ]);
    }

    // Mengambil daftar kelas yang diajar guru untuk mapel tertentu agar bisa dipilih saat input nilai.
    public function kelasOptions(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:10|exists:mst_mapel,KODE_MAPEL',
            'kode_ta' => 'nullable|integer',
        ]);

        $this->ensureGuruCanAccessMapel($request, $request->kode_mapel);

        $kelasIds = $this->getAuthorizedTeachingClassIds($request, $request->kode_mapel);

        $data = MstKelas::query()
            ->whereIn('ID_KELAS', $kelasIds)
            ->orderBy('KODE_KELAS')
            ->get()
            ->map(function ($kelas) use ($request) {
                $jumlahSiswa = SiswaKelas::query()
                    ->where('ID_KELAS', $kelas->ID_KELAS)
                    ->when($request->filled('kode_ta'), fn ($q) => $q->where('KODE_TA', $request->kode_ta))
                    ->count();

                return [
                    'id_kelas' => $kelas->ID_KELAS,
                    'kode_kelas' => $kelas->KODE_KELAS,
                    'jumlah_siswa' => $jumlahSiswa,
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Daftar kelas ajar guru berhasil diambil',
            'data' => $data,
        ]);
    }

    // Mengambil daftar siswa dalam kelas yang dipilih guru untuk mapel tertentu.
    public function siswaOptions(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:10|exists:mst_mapel,KODE_MAPEL',
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'nullable|integer',
            'search' => 'nullable|string',
        ]);

        $this->ensureGuruCanAccessMapel($request, $request->kode_mapel);
        $this->ensureGuruCanAccessClass($request, $request->kode_mapel, $request->id_kelas);

        $query = SiswaKelas::with(['siswa', 'kelas'])
            ->where('ID_KELAS', $request->id_kelas)
            ->when($request->filled('kode_ta'), fn ($q) => $q->where('KODE_TA', $request->kode_ta));

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                    ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('ID_SISWA_KELAS')
            ->get()
            ->map(function ($item) {
                return [
                    'id_siswa_kelas' => $item->ID_SISWA_KELAS,
                    'id_kelas' => $item->ID_KELAS,
                    'kode_kelas' => optional($item->kelas)->KODE_KELAS,
                    'kode_ta' => $item->KODE_TA,
                    'id_siswa_tetap' => $item->ID_SISWA_TETAP,
                    'nisn' => optional($item->siswa)->NISN_SISWA,
                    'nama' => optional($item->siswa)->NAMA_SISWA_TETAP,
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Daftar siswa per kelas berhasil diambil',
            'data' => $data,
        ]);
    }

    public function rekapKelasSemester(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'required|integer|exists:ref_ta,KODE_TA',
            'search' => 'nullable|string|max:100',
            'export' => 'nullable|in:excel',
        ]);

        $tahunAjaran = RefTa::query()->findOrFail($request->kode_ta);
        $kelas = MstKelas::query()->findOrFail($request->id_kelas);

        $query = DtNilai::with([
            'mapel',
            'siswaKelas.siswa',
            'siswaKelas.kelas',
        ])
            ->where('JENIS_NILAI', 'Nilai Akhir')
            ->whereHas('siswaKelas', function ($q) use ($request) {
                $q->where('ID_KELAS', $request->id_kelas)
                    ->where('KODE_TA', $request->kode_ta);
            });

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->whereHas('siswaKelas.siswa', function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                    ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });
        }

        $rows = $query->orderBy('ID_SISWA_KELAS')->orderBy('KODE_MAPEL')->get()
            ->groupBy('ID_SISWA_KELAS')
            ->map(function ($items) use ($tahunAjaran, $kelas) {
                $first = $items->first();

                return [
                    'id_siswa_kelas' => (int) $first->ID_SISWA_KELAS,
                    'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
                    'nama_siswa' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                    'kode_kelas' => $kelas->KODE_KELAS,
                    'tahun_ajaran' => $tahunAjaran->TA,
                    'semester' => $tahunAjaran->SEMESTER,
                    'jumlah_mapel' => $items->count(),
                    'rata_rata_nilai' => round($items->avg('NILAI_KOMPONEN') ?? 0, 2),
                    'detail_nilai' => $items->map(function ($item) {
                        return [
                            'kode_mapel' => $item->KODE_MAPEL,
                            'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
                            'nilai_akhir' => $item->NILAI_KOMPONEN,
                        ];
                    })->values()->all(),
                ];
            })
            ->values();

        if ($request->input('export') === 'excel') {
            $filename = 'rekap_nilai_kelas_' . $kelas->KODE_KELAS . '_' . $tahunAjaran->SEMESTER . '_' . now()->format('Ymd_His') . '.xlsx';

            return Excel::download(new NilaiKelasSemesterExport($rows), $filename);
        }

        return response()->json([
            'message' => 'Rekap nilai akademik per kelas per semester berhasil diambil',
            'data' => [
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
            ],
        ]);
    }

    // Mengambil seluruh kode mapel yang memang boleh diakses guru login.
    private function getAuthorizedMapelCodes(Request $request): array
    {
        $user = $request->user();

        if (!$user instanceof Karyawan) {
            throw new AuthorizationException('Akses nilai hanya tersedia untuk guru atau wali kelas.');
        }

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
            throw new AuthorizationException('Guru atau wali kelas belum memiliki mapel yang terdaftar.');
        }

        return $mapelCodes;
    }

    // Memastikan guru memang punya hak akses ke mapel yang dipilih.
    private function ensureGuruCanAccessMapel(Request $request, string $kodeMapel): void
    {
        if (!in_array(trim($kodeMapel), $this->getAuthorizedMapelCodes($request), true)) {
            throw new AuthorizationException('Guru atau wali kelas tidak memiliki akses ke mapel ini.');
        }
    }

    // Mengambil daftar kelas yang benar-benar diajar guru untuk mapel tertentu berdasarkan jadwal.
    private function getAuthorizedTeachingClassIds(Request $request, string $kodeMapel): array
    {
        $user = $request->user();

        if (!$user instanceof Karyawan) {
            throw new AuthorizationException('Akses nilai hanya tersedia untuk guru atau wali kelas.');
        }

        $kelasIds = $user->jadwal()
            ->where('KODE_MAPEL', trim($kodeMapel))
            ->whereNotNull('ID_KELAS')
            ->distinct()
            ->pluck('ID_KELAS')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($kelasIds)) {
            throw new AuthorizationException('Guru atau wali kelas belum memiliki kelas ajar terdaftar untuk mapel ini.');
        }

        return $kelasIds;
    }

    // Memastikan guru memang mengajar kelas yang dipilih pada mapel tersebut.
    private function ensureGuruCanAccessClass(Request $request, string $kodeMapel, int $idKelas): void
    {
        if (!in_array($idKelas, $this->getAuthorizedTeachingClassIds($request, $kodeMapel), true)) {
            throw new AuthorizationException('Guru atau wali kelas tidak memiliki akses ke kelas ini untuk mapel yang dipilih.');
        }
    }

    // Memastikan siswa yang dipilih berada pada kelas yang memang diajar guru untuk mapel tersebut.
    private function ensureGuruCanAccessStudentClass(Request $request, string $kodeMapel, int $idSiswaKelas): void
    {
        $siswaKelas = SiswaKelas::query()
            ->select(['ID_SISWA_KELAS', 'ID_KELAS'])
            ->findOrFail($idSiswaKelas);

        $this->ensureGuruCanAccessClass($request, $kodeMapel, (int) $siswaKelas->ID_KELAS);
    }

    private function refreshNilaiAkhirAndRapor(int $idSiswaKelas, string $kodeMapel): void
    {
        $komponen = DtNilai::query()
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->where('KODE_MAPEL', $kodeMapel)
            ->whereIn('JENIS_NILAI', ['Harian', 'PTS', 'Assessment', 'Praktik'])
            ->get();

        if ($komponen->isEmpty()) {
            DtNilai::query()
                ->where('ID_SISWA_KELAS', $idSiswaKelas)
                ->where('KODE_MAPEL', $kodeMapel)
                ->where('JENIS_NILAI', 'Nilai Akhir')
                ->delete();

            $this->syncRaporWithNilaiAkhir($idSiswaKelas, $kodeMapel);
            return;
        }

        $nilaiAkhir = round($komponen->avg('NILAI_KOMPONEN') ?? 0, 2);

        $existingNilaiAkhir = DtNilai::query()
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->where('KODE_MAPEL', $kodeMapel)
            ->where('JENIS_NILAI', 'Nilai Akhir')
            ->orderBy('ID_DT_NILAI')
            ->get();

        $record = $existingNilaiAkhir->first() ?? new DtNilai();

        $record->ID_SISWA_KELAS = $idSiswaKelas;
        $record->KODE_MAPEL = $kodeMapel;
        $record->JENIS_NILAI = 'Nilai Akhir';
        $record->NILAI_KOMPONEN = $nilaiAkhir;
        $record->save();

        if ($existingNilaiAkhir->count() > 1) {
            DtNilai::query()
                ->where('ID_SISWA_KELAS', $idSiswaKelas)
                ->where('KODE_MAPEL', $kodeMapel)
                ->where('JENIS_NILAI', 'Nilai Akhir')
                ->where('ID_DT_NILAI', '!=', $record->ID_DT_NILAI)
                ->delete();
        }

        $this->syncRaporWithNilaiAkhir($idSiswaKelas, $kodeMapel);
    }

    private function syncRaporWithNilaiAkhir(int $idSiswaKelas, string $kodeMapel): void
    {
        $nilaiAkhir = DtNilai::query()
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->where('KODE_MAPEL', $kodeMapel)
            ->where('JENIS_NILAI', 'Nilai Akhir')
            ->first();

        if (! $nilaiAkhir) {
            TrRapor::query()
                ->where('ID_SISWA_KELAS', $idSiswaKelas)
                ->where('KODE_MAPEL', $kodeMapel)
                ->delete();

            $this->markRaporAsUpdated($idSiswaKelas);
            return;
        }

        $existingRapor = TrRapor::query()
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->where('KODE_MAPEL', $kodeMapel)
            ->orderBy('ID_TR_RAPOR')
            ->get();

        $rapor = $existingRapor->first() ?? new TrRapor();

        $rapor->ID_SISWA_KELAS = $idSiswaKelas;
        $rapor->KODE_MAPEL = $kodeMapel;
        $rapor->NILAI_AKHIR_MAPEL = $nilaiAkhir->NILAI_KOMPONEN;
        $rapor->save();

        if ($existingRapor->count() > 1) {
            TrRapor::query()
                ->where('ID_SISWA_KELAS', $idSiswaKelas)
                ->where('KODE_MAPEL', $kodeMapel)
                ->where('ID_TR_RAPOR', '!=', $rapor->ID_TR_RAPOR)
                ->delete();
        }

        $this->markRaporAsUpdated($idSiswaKelas);
    }

    private function markRaporAsUpdated(int $idSiswaKelas): void
    {
        $key = 'rapor_meta:' . $idSiswaKelas;
        $meta = Cache::get($key, []);
        $meta['last_kalkulasi_at'] = now()->toDateTimeString();
        $meta['status_finalisasi'] = 'draft';
        $meta['finalized_at'] = null;
        Cache::forever($key, $meta);
    }
}
