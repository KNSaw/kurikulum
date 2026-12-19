<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DtNilai;
use App\Models\Karyawan;
use App\Models\MstKelas;
use App\Models\PresensiSiswa;
use App\Models\RefTa;
use App\Models\SiswaKelas;
use App\Models\TrRapor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TrRaporController extends Controller
{
    // Menampilkan daftar rapor kelas dalam level siswa untuk kebutuhan wali kelas.
    public function index(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'nullable|integer',
            'search' => 'nullable|string',
        ]);

        $this->ensureGuruCanAccessClass($request, (int) $request->id_kelas);

        $query = TrRapor::with([
            'mapel',
            'siswaKelas.siswa',
            'siswaKelas.kelas',
        ])->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
        ->whereHas('siswaKelas', function ($q) use ($request) {
            $q->where('ID_KELAS', $request->id_kelas);

            if ($request->filled('kode_ta')) {
                $q->where('KODE_TA', $request->kode_ta);
            }
        });

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->whereHas('siswaKelas.siswa', function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                    ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('ID_SISWA_KELAS')->orderBy('KODE_MAPEL')->get()
            ->groupBy('ID_SISWA_KELAS')
            ->map(function ($items) {
                $normalizedItems = $items->groupBy('KODE_MAPEL')
                    ->map(fn ($group) => $group->sortByDesc('ID_TR_RAPOR')->first())
                    ->sortBy('KODE_MAPEL')
                    ->values();

                $first = $normalizedItems->first();
                $meta = $this->getRaporMeta((int) $first->ID_SISWA_KELAS);

                return [
                    'id_siswa_kelas' => $first->ID_SISWA_KELAS,
                    'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
                    'nama' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                    'id_kelas' => optional($first->siswaKelas)->ID_KELAS,
                    'kode_kelas' => optional(optional($first->siswaKelas)->kelas)->KODE_KELAS,
                    'kode_ta' => optional($first->siswaKelas)->KODE_TA,
                    'jumlah_mapel' => $normalizedItems->count(),
                    'rata_rata_rapor' => round($normalizedItems->avg('NILAI_AKHIR_MAPEL') ?? 0, 2),
                    'status_finalisasi' => $meta['status_finalisasi'],
                    'catatan_wali_kelas' => $meta['catatan_wali_kelas'],
                    'finalized_at' => $meta['finalized_at'],
                    'detail_nilai_mapel' => $normalizedItems->map(fn ($item) => [
                        'id_tr_rapor' => $item->ID_TR_RAPOR,
                        'kode_mapel' => $item->KODE_MAPEL,
                        'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
                        'nilai_akhir_mapel' => $item->NILAI_AKHIR_MAPEL,
                    ])->values(),
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Daftar rapor kelas berhasil diambil',
            'data' => $data,
        ]);
    }

    // Mengkalkulasi rapor dari seluruh nilai akhir mapel ke tabel tr_rapor, bisa per kelas atau per siswa.
    public function kalkulasi(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required_without:id_siswa_kelas|integer|exists:mst_kelas,ID_KELAS',
            'id_siswa_kelas' => 'required_without:id_kelas|integer|exists:siswa_kelas,ID_SISWA_KELAS',
            'kode_ta' => 'nullable|integer',
        ]);

        if ($request->filled('id_kelas')) {
            $this->ensureGuruCanAccessClass($request, (int) $request->id_kelas);
        }

        if ($request->filled('id_siswa_kelas')) {
            $this->ensureGuruCanAccessStudentRapor($request, (int) $request->id_siswa_kelas);
        }

        $nilaiAkhirList = DtNilai::with(['mapel', 'siswaKelas.siswa', 'siswaKelas.kelas'])
            ->where('JENIS_NILAI', 'Nilai Akhir')
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
            ->when($request->filled('id_siswa_kelas'), fn ($q) => $q->where('ID_SISWA_KELAS', $request->id_siswa_kelas))
            ->when($request->filled('id_kelas') || $request->filled('kode_ta'), function ($q) use ($request) {
                $q->whereHas('siswaKelas', function ($sub) use ($request) {
                    if ($request->filled('id_kelas')) {
                        $sub->where('ID_KELAS', $request->id_kelas);
                    }

                    if ($request->filled('kode_ta')) {
                        $sub->where('KODE_TA', $request->kode_ta);
                    }
                });
            })
            ->orderBy('ID_SISWA_KELAS')
            ->orderBy('KODE_MAPEL')
            ->get();

        if ($nilaiAkhirList->isEmpty()) {
            return response()->json([
                'message' => 'Belum ada nilai akhir mapel yang bisa dikalkulasi ke rapor',
                'data' => [
                    'diproses' => 0,
                    'dibuat' => 0,
                    'diperbarui' => 0,
                ],
            ], 422);
        }

        $created = 0;
        $updated = 0;
        $touchedStudents = [];

        foreach ($nilaiAkhirList as $nilai) {
            $rapor = TrRapor::where('ID_SISWA_KELAS', $nilai->ID_SISWA_KELAS)
                ->where('KODE_MAPEL', $nilai->KODE_MAPEL)
                ->first();

            if ($rapor) {
                $rapor->NILAI_AKHIR_MAPEL = $nilai->NILAI_KOMPONEN;
                $rapor->save();
                $updated++;
            } else {
                TrRapor::create([
                    'ID_SISWA_KELAS' => $nilai->ID_SISWA_KELAS,
                    'KODE_MAPEL' => $nilai->KODE_MAPEL,
                    'NILAI_AKHIR_MAPEL' => $nilai->NILAI_KOMPONEN,
                ]);
                $created++;
            }

            $touchedStudents[(int) $nilai->ID_SISWA_KELAS] = true;
        }

        foreach (array_keys($touchedStudents) as $idSiswaKelas) {
            $meta = $this->getRaporMeta($idSiswaKelas);
            $meta['last_kalkulasi_at'] = now()->toDateTimeString();
            $meta['status_finalisasi'] = 'draft';
            Cache::forever($this->raporMetaKey($idSiswaKelas), $meta);
        }

        return response()->json([
            'message' => 'Proses kalkulasi rapor berhasil',
            'data' => [
                'diproses' => $nilaiAkhirList->count(),
                'dibuat' => $created,
                'diperbarui' => $updated,
                'siswa_terdampak' => count($touchedStudents),
            ],
        ]);
    }

    // Menyimpan catatan wali kelas untuk satu siswa sebagai bagian dari finalisasi rapor.
    public function updateCatatan(Request $request, int $idSiswaKelas)
    {
        $request->validate([
            'catatan_wali_kelas' => 'required|string|max:1000',
        ]);

        $this->ensureGuruCanAccessStudentRapor($request, $idSiswaKelas);

        $rapor = TrRapor::with(['siswaKelas.siswa', 'siswaKelas.kelas'])
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
            ->orderBy('KODE_MAPEL')
            ->get();

        if ($rapor->isEmpty()) {
            return response()->json([
                'message' => 'Data rapor siswa belum tersedia. Jalankan kalkulasi rapor terlebih dahulu.',
            ], 404);
        }

        $meta = $this->getRaporMeta($idSiswaKelas);
        $meta['catatan_wali_kelas'] = trim($request->catatan_wali_kelas);
        Cache::forever($this->raporMetaKey($idSiswaKelas), $meta);

        $first = $rapor->first();

        return response()->json([
            'message' => 'Catatan wali kelas berhasil diperbarui',
            'data' => [
                'id_siswa_kelas' => $idSiswaKelas,
                'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
                'nama' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                'kode_kelas' => optional(optional($first->siswaKelas)->kelas)->KODE_KELAS,
                'catatan_wali_kelas' => $meta['catatan_wali_kelas'],
            ],
        ]);
    }

    // Menandai rapor siswa sebagai final setelah data rapor tersedia.
    public function finalisasi(Request $request, int $idSiswaKelas)
    {
        $this->ensureGuruCanAccessStudentRapor($request, $idSiswaKelas);

        $rapor = TrRapor::where('ID_SISWA_KELAS', $idSiswaKelas)
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
            ->count();

        if ($rapor === 0) {
            return response()->json([
                'message' => 'Data rapor siswa belum tersedia. Jalankan kalkulasi rapor terlebih dahulu.',
            ], 404);
        }

        $meta = $this->getRaporMeta($idSiswaKelas);
        $meta['status_finalisasi'] = 'final';
        $meta['finalized_at'] = now()->toDateTimeString();
        Cache::forever($this->raporMetaKey($idSiswaKelas), $meta);

        return response()->json([
            'message' => 'Rapor berhasil difinalisasi',
            'data' => [
                'id_siswa_kelas' => $idSiswaKelas,
                'status_finalisasi' => $meta['status_finalisasi'],
                'finalized_at' => $meta['finalized_at'],
            ],
        ]);
    }

    // Mengembalikan status finalisasi rapor siswa dari final ke draft.
    public function resetFinalisasi(Request $request, int $idSiswaKelas)
    {
        $this->ensureGuruCanAccessStudentRapor($request, $idSiswaKelas);

        $rapor = TrRapor::where('ID_SISWA_KELAS', $idSiswaKelas)
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
            ->count();

        if ($rapor === 0) {
            return response()->json([
                'message' => 'Data rapor siswa belum tersedia.',
            ], 404);
        }

        $meta = $this->getRaporMeta($idSiswaKelas);
        $meta['status_finalisasi'] = 'draft';
        $meta['finalized_at'] = null;
        Cache::forever($this->raporMetaKey($idSiswaKelas), $meta);

        return response()->json([
            'message' => 'Finalisasi rapor berhasil direset',
            'data' => [
                'id_siswa_kelas' => $idSiswaKelas,
                'status_finalisasi' => $meta['status_finalisasi'],
                'finalized_at' => $meta['finalized_at'],
                'catatan_wali_kelas' => $meta['catatan_wali_kelas'],
            ],
        ]);
    }

    // Menyiapkan data rapor siswa untuk tampilan cetak HTML atau respons JSON.
    public function cetak(Request $request, int $idSiswaKelas)
    {
        $this->ensureGuruCanAccessStudentRapor($request, $idSiswaKelas);

        $rapor = TrRapor::with([
            'mapel',
            'siswaKelas.siswa',
            'siswaKelas.kelas',
        ])->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
            ->orderBy('KODE_MAPEL')
            ->get();

        if ($rapor->isEmpty()) {
            return response()->json([
                'message' => 'Data rapor siswa belum tersedia.',
            ], 404);
        }

        $normalizedRapor = $rapor->groupBy('KODE_MAPEL')
            ->map(fn ($group) => $group->sortByDesc('ID_TR_RAPOR')->first())
            ->sortBy('KODE_MAPEL')
            ->values();

        $first = $normalizedRapor->first();
        $meta = $this->getRaporMeta($idSiswaKelas);
        $presensi = $this->getPresensiSummary($idSiswaKelas);

        $data = [
            'id_siswa_kelas' => $idSiswaKelas,
            'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
            'nama' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
            'id_kelas' => optional($first->siswaKelas)->ID_KELAS,
            'kode_kelas' => optional(optional($first->siswaKelas)->kelas)->KODE_KELAS,
            'kode_ta' => optional($first->siswaKelas)->KODE_TA,
            'status_finalisasi' => $meta['status_finalisasi'],
            'finalized_at' => $meta['finalized_at'],
            'catatan_wali_kelas' => $meta['catatan_wali_kelas'],
            'presensi' => $presensi,
            'rata_rata_rapor' => round($normalizedRapor->avg('NILAI_AKHIR_MAPEL') ?? 0, 2),
            'detail_nilai_mapel' => $normalizedRapor->map(fn ($item) => [
                'id_tr_rapor' => $item->ID_TR_RAPOR,
                'kode_mapel' => $item->KODE_MAPEL,
                'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
                'nilai_akhir_mapel' => $item->NILAI_AKHIR_MAPEL,
            ])->values(),
        ];

        if ($request->query('format') === 'html') {
            $rows = $data['detail_nilai_mapel']->map(function ($item) {
                return '<tr>'
                    . '<td>' . e($item['kode_mapel']) . '</td>'
                    . '<td>' . e($item['nama_mapel']) . '</td>'
                    . '<td>' . e((string) $item['nilai_akhir_mapel']) . '</td>'
                    . '</tr>';
            })->implode('');

            $html = '
            <html>
            <head>
                <title>Cetak Rapor Siswa</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 24px; color: #111827; }
                    h2, h3 { margin-bottom: 12px; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                    td, th { border: 1px solid #374151; padding: 8px; text-align: left; }
                    .meta { margin-bottom: 20px; }
                </style>
            </head>
            <body>
                <h2>Rapor Siswa</h2>
                <table class="meta">
                    <tr><th>NISN</th><td>' . e((string) $data['nisn']) . '</td></tr>
                    <tr><th>Nama</th><td>' . e((string) $data['nama']) . '</td></tr>
                    <tr><th>Kelas</th><td>' . e((string) $data['kode_kelas']) . '</td></tr>
                    <tr><th>Tahun Ajaran</th><td>' . e((string) $data['kode_ta']) . '</td></tr>
                    <tr><th>Status Finalisasi</th><td>' . e((string) $data['status_finalisasi']) . '</td></tr>
                    <tr><th>Catatan Wali Kelas</th><td>' . e((string) $data['catatan_wali_kelas']) . '</td></tr>
                    <tr><th>Presensi</th><td>H: ' . e((string) $presensi['hadir']) . ' | S: ' . e((string) $presensi['sakit']) . ' | I: ' . e((string) $presensi['izin']) . ' | A: ' . e((string) $presensi['alpha']) . '</td></tr>
                    <tr><th>Rata-rata</th><td>' . e((string) $data['rata_rata_rapor']) . '</td></tr>
                </table>
                <h3>Detail Nilai Mapel</h3>
                <table>
                    <tr><th>Kode Mapel</th><th>Nama Mapel</th><th>Nilai Akhir</th></tr>
                    ' . $rows . '
                </table>
            </body>
            </html>';

            return response($html)->header('Content-Type', 'text/html');
        }

        return response()->json([
            'message' => 'Rapor siswa siap dicetak',
            'data' => $data,
        ]);
    }

    public function rekapKelasSemester(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'required|integer|exists:ref_ta,KODE_TA',
            'search' => 'nullable|string|max:100',
        ]);

        return response()->json([
            'message' => 'Rapor per kelas per semester berhasil diambil',
            'data' => $this->buildRaporKelasSemesterData($request),
        ]);
    }

    public function cetakKelasSemester(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|integer|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'required|integer|exists:ref_ta,KODE_TA',
            'search' => 'nullable|string|max:100',
        ]);

        $data = $this->buildRaporKelasSemesterData($request);

        $pdf = Pdf::loadView('pdf.rapor-kelas-semester', [
            'kelas' => $data['kelas'],
            'tahunAjaran' => $data['tahun_ajaran'],
            'rekap' => $data['rekap'],
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        $filename = 'rapor_kelas_' . $data['kelas']['kode_kelas'] . '_' . $data['tahun_ajaran']['semester'] . '_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }

    // Membentuk cache key untuk metadata finalisasi rapor per siswa.
    private function raporMetaKey(int $idSiswaKelas): string
    {
        return 'rapor_meta:' . $idSiswaKelas;
    }

    // Mengambil metadata rapor seperti catatan wali kelas dan status finalisasi dari cache aplikasi.
    private function getRaporMeta(int $idSiswaKelas): array
    {
        $meta = Cache::get($this->raporMetaKey($idSiswaKelas), []);

        return [
            'catatan_wali_kelas' => (string) ($meta['catatan_wali_kelas'] ?? ''),
            'status_finalisasi' => (string) ($meta['status_finalisasi'] ?? 'draft'),
            'finalized_at' => $meta['finalized_at'] ?? null,
            'last_kalkulasi_at' => $meta['last_kalkulasi_at'] ?? null,
        ];
    }

    // Mengambil ringkasan presensi siswa untuk dilampirkan pada hasil rapor.
    private function getPresensiSummary(int $idSiswaKelas): array
    {
        $base = PresensiSiswa::where('ID_SISWA_KELAS', $idSiswaKelas);

        return [
            'hadir' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'H')->count(),
            'sakit' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'S')->count(),
            'izin' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'I')->count(),
            'alpha' => (clone $base)->where('STATUS_PRESENSI_SISWA', 'A')->count(),
        ];
    }

    private function buildRaporKelasSemesterData(Request $request): array
    {
        $tahunAjaran = RefTa::query()->findOrFail($request->kode_ta);
        $kelas = MstKelas::query()->findOrFail($request->id_kelas);

        $query = TrRapor::with([
            'mapel',
            'siswaKelas.siswa',
            'siswaKelas.kelas',
        ])->whereHas('siswaKelas', function ($q) use ($request) {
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

        $rekap = $query->orderBy('ID_SISWA_KELAS')->orderBy('KODE_MAPEL')->get()
            ->groupBy('ID_SISWA_KELAS')
            ->map(function ($items) use ($tahunAjaran, $kelas) {
                $first = $items->first();
                $meta = $this->getRaporMeta((int) $first->ID_SISWA_KELAS);

                return [
                    'id_siswa_kelas' => (int) $first->ID_SISWA_KELAS,
                    'nisn' => optional(optional($first->siswaKelas)->siswa)->NISN_SISWA,
                    'nama_siswa' => optional(optional($first->siswaKelas)->siswa)->NAMA_SISWA_TETAP,
                    'kode_kelas' => $kelas->KODE_KELAS,
                    'tahun_ajaran' => $tahunAjaran->TA,
                    'semester' => $tahunAjaran->SEMESTER,
                    'jumlah_mapel' => $items->count(),
                    'rata_rata_rapor' => round($items->avg('NILAI_AKHIR_MAPEL') ?? 0, 2),
                    'status_finalisasi' => $meta['status_finalisasi'],
                    'catatan_wali_kelas' => $meta['catatan_wali_kelas'],
                    'detail_nilai_mapel' => $items->map(function ($item) {
                        return [
                            'kode_mapel' => $item->KODE_MAPEL,
                            'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
                            'nilai_akhir_mapel' => $item->NILAI_AKHIR_MAPEL,
                        ];
                    })->values()->all(),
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
            'rekap' => $rekap,
        ];
    }

    private function getAuthenticatedKaryawan(Request $request): Karyawan
    {
        $user = $request->user();

        if (!$user instanceof Karyawan) {
            throw new AuthorizationException('Akses rapor hanya tersedia untuk guru atau wali kelas.');
        }

        return $user;
    }

    private function isWaliKelas(Request $request): bool
    {
        $user = $this->getAuthenticatedKaryawan($request);

        return $user->tokenCan('role:wali_kelas');
    }

    private function getAuthorizedMapelCodes(Request $request): array
    {
        if ($this->isWaliKelas($request)) {
            return \App\Models\MstMapel::query()
                ->pluck('KODE_MAPEL')
                ->filter()
                ->map(fn ($kode) => trim((string) $kode))
                ->unique()
                ->values()
                ->all();
        }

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
            throw new AuthorizationException('Guru atau wali kelas belum memiliki mapel yang terdaftar.');
        }

        return $mapelCodes;
    }

    private function getAuthorizedTeachingClassIds(Request $request): array
    {
        $user = $this->getAuthenticatedKaryawan($request);

        $kelasIds = $user->jadwal()
            ->whereNotNull('ID_KELAS')
            ->distinct()
            ->pluck('ID_KELAS')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($kelasIds)) {
            throw new AuthorizationException('Guru atau wali kelas belum memiliki kelas ajar yang terdaftar.');
        }

        return $kelasIds;
    }

    private function ensureGuruCanAccessClass(Request $request, int $idKelas): void
    {
        if (!in_array($idKelas, $this->getAuthorizedTeachingClassIds($request), true)) {
            throw new AuthorizationException('Guru atau wali kelas tidak memiliki akses ke kelas ini.');
        }
    }

    private function ensureGuruCanAccessStudentRapor(Request $request, int $idSiswaKelas): void
    {
        $siswaKelas = SiswaKelas::query()
            ->select(['ID_SISWA_KELAS', 'ID_KELAS'])
            ->findOrFail($idSiswaKelas);

        $this->ensureGuruCanAccessClass($request, (int) $siswaKelas->ID_KELAS);

        $hasAccessibleRapor = TrRapor::query()
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->whereIn('KODE_MAPEL', $this->getAuthorizedMapelCodes($request))
            ->exists();

        if (!$hasAccessibleRapor) {
            throw new AuthorizationException('Guru atau wali kelas tidak memiliki akses ke rapor siswa ini.');
        }
    }

    public function updateDeskripsiCP(Request $request, $id)
    {
        $validated = $request->validate([
            'deskripsi_cp' => 'required|string',
        ]);

        $rapor = TrRapor::where('id_siswa_kelas', $id)->firstOrFail();

        $rapor->deskripsi_cp = $validated['deskripsi_cp'];
        $rapor->save();

        return response()->json([
            'success' => true,
            'message' => 'Deskripsi CP berhasil diperbarui',
            'data' => $rapor,
        ]);
    }
}
