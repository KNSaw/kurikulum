<?php

namespace App\Http\Controllers;

use App\Services\ProtaProsemService;
use App\Models\GuruMapel;
use Illuminate\Http\Request;

class ProtaProsemController extends Controller
{
    public function __construct(private ProtaProsemService $service) {}

    public function options(Request $request)
    {
        $tahunAjaran = $this->service->getTahunAjaranOptions();
        $currentTa = $this->service->getCurrentTahunAjaran();
        $semesterOptions = $this->service->getSemesterOptions();

        return response()->json([
            'message' => 'Data opsi filter berhasil diambil.',
            'data' => [
                'tahun_ajaran' => $tahunAjaran,
                'current_tahun_ajaran' => $currentTa,
                'semester' => $semesterOptions,
            ],
        ]);
    }

    public function index(Request $request)
    {
        $guruMapel = $this->service->getGuruMapelLogin();
        if (!$guruMapel) {
            return response()->json(['message' => 'Data guru mapel tidak ditemukan.'], 404);
        }

        $kodeTa = $request->filled('kode_ta') ? (string) $request->kode_ta : null;
        $semester = $request->filled('semester') ? $request->semester : null;

        $data = $this->service->getAll($guruMapel, $kodeTa, $semester);

        return response()->json([
            'message' => 'Data Program Tahunan & Program Semester berhasil diambil.',
            'data'    => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_atp'           => 'required|integer|exists:mst_arah_tujuan_pembelajaran,ID_ATP',
            'kode_mapel'       => 'required|string|max:10|exists:mst_mapel,KODE_MAPEL',
            'pokok_materi'     => 'required|string|max:100',
            'alokasi_jp'       => 'required|numeric|min:0',
            'alokasi_ta'       => 'required|string|max:10',
            'alokasi_semester' => 'required|in:Ganjil,Genap',
            'alokasi_bulan'    => 'required|string|max:100',
            'alokasi_minggu'   => 'required|integer|min:1',
        ]);

        $guruMapel = $this->service->getGuruMapelLogin();
        if (!$guruMapel) {
            return response()->json(['message' => 'Data guru mapel tidak ditemukan.'], 404);
        }

        $pp = $this->service->store($guruMapel, $validated);

        return response()->json([
            'message' => 'Prota & Prosem berhasil ditambahkan.',
            'data'    => [
                'id_prota_prosem'  => $pp->ID_PROTA_PROSEM,
                'id_atp'           => $pp->ID_ATP,
                'kode_mapel'       => $pp->KODE_MAPEL,
                'pokok_materi'     => $pp->POKOK_MATERI,
                'alokasi_jp'       => $pp->ALOKASI_JP,
                'alokasi_ta'       => $pp->ALOKASI_TA,
                'alokasi_semester' => $pp->ALOKASI_SEMESTER,
                'alokasi_bulan'    => $pp->ALOKASI_BULAN,
                'alokasi_minggu'   => $pp->ALOKASI_MINGGU,
            ],
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'pokok_materi'     => 'sometimes|string|max:100',
            'alokasi_jp'       => 'sometimes|numeric|min:0',
            'alokasi_bulan'    => 'sometimes|string|max:100',
            'alokasi_minggu'   => 'sometimes|integer|min:1',
            'alokasi_ta'       => 'sometimes|string|max:10',
            'alokasi_semester' => 'sometimes|in:Ganjil,Genap',
        ]);

        $guruMapel = $this->service->getGuruMapelLogin();
        if (!$guruMapel) {
            return response()->json(['message' => 'Data guru mapel tidak ditemukan.'], 404);
        }

        $pp = $this->service->update($guruMapel, $id, $validated);

        return response()->json([
            'message' => 'Prota & Prosem berhasil diperbarui.',
            'data'    => [
                'id_prota_prosem'  => $pp->ID_PROTA_PROSEM,
                'pokok_materi'     => $pp->POKOK_MATERI,
                'alokasi_jp'       => $pp->ALOKASI_JP,
                'alokasi_ta'       => $pp->ALOKASI_TA,
                'alokasi_semester' => $pp->ALOKASI_SEMESTER,
                'alokasi_bulan'    => $pp->ALOKASI_BULAN,
                'alokasi_minggu'   => $pp->ALOKASI_MINGGU,
            ],
        ]);
    }

    // SOFT DELETE - Set IS_DELETE = 1
    public function destroy(int $id)
    {
        $guruMapel = $this->service->getGuruMapelLogin();
        if (!$guruMapel) {
            return response()->json(['message' => 'Data guru mapel tidak ditemukan.'], 404);
        }

        $this->service->destroy($guruMapel, $id);

        return response()->json([
            'message' => 'Prota & Prosem berhasil dihapus.',
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'nullable|string|min:1|max:50',
            'search' => 'nullable|string|min:1|max:50',
        ]);

        $keyword = trim((string) ($request->input('keyword') ?? $request->input('search') ?? ''));

        if ($keyword === '') {
            return response()->json([
                'message' => 'Parameter keyword atau search wajib diisi.',
            ], 422);
        }

        $guruMapel = $this->service->getGuruMapelLogin();
        if (!$guruMapel) {
            return response()->json(['message' => 'Data guru mapel tidak ditemukan.'], 404);
        }

        $data = $this->service->search($guruMapel, $keyword);

        return response()->json([
            'message' => 'Hasil pencarian Prota & Prosem.',
            'keyword' => $keyword,
            'data'    => $data,
        ]);
    }

    // ========== EXPORT PDF PER MAPEL ==========

    public function checkExportReady(Request $request, string $kodeMapel)
    {
        $kodeTa = $request->query('kode_ta');
        
        $guruMapel = $this->service->getGuruMapelLogin();
        if (!$guruMapel) {
            return response()->json(['message' => 'Data guru mapel tidak ditemukan.'], 404);
        }

        $isAuthorized = GuruMapel::where('NIP_KARYAWAN', $guruMapel->NIP_KARYAWAN)
            ->where('KODE_MAPEL', $kodeMapel)
            ->exists();

        if (!$isAuthorized) {
            return response()->json(['message' => 'Anda tidak memiliki akses.'], 403);
        }

        $validatedCount = \App\Models\MstProtaProsem::where('KODE_MAPEL', $kodeMapel)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereNotNull('NIP_VALIDATOR_PROTA_PROSEM')
            ->when($kodeTa, fn($q) => $q->where('ALOKASI_TA', $kodeTa))
            ->count();

        $totalCount = \App\Models\MstProtaProsem::where('KODE_MAPEL', $kodeMapel)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->when($kodeTa, fn($q) => $q->where('ALOKASI_TA', $kodeTa))
            ->count();

        $isReady = $validatedCount > 0 && $validatedCount === $totalCount;

        return response()->json([
            'success' => true,
            'data' => [
                'is_ready' => $isReady,
                'validated_count' => $validatedCount,
                'total_count' => $totalCount,
                'message' => $isReady 
                    ? 'Data siap diunduh' 
                    : ($validatedCount === 0 
                        ? 'Belum ada data yang tervalidasi' 
                        : "Masih ada " . ($totalCount - $validatedCount) . " data yang belum tervalidasi")
            ]
        ]);
    }

    public function export(Request $request, string $kodeMapel)
    {
        try {
            $kodeTa = $request->query('kode_ta');
            
            $guruMapel = $this->service->getGuruMapelLogin();
            if (!$guruMapel) {
                return response()->json(['message' => 'Data guru mapel tidak ditemukan.'], 404);
            }

            $isAuthorized = GuruMapel::where('NIP_KARYAWAN', $guruMapel->NIP_KARYAWAN)
                ->where('KODE_MAPEL', $kodeMapel)
                ->exists();

            if (!$isAuthorized) {
                return response()->json(['message' => 'Anda tidak memiliki akses ke mata pelajaran ini.'], 403);
            }

            $pdf = $this->service->generatePdf($kodeMapel, $kodeTa);
            
            $filename = "Prota_Prosem_{$kodeMapel}_" . now()->format('Ymd_His') . ".pdf";
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengunduh PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========== EXPORT PDF SEMUA DATA ==========

    /**
     * Unduh semua data Prota & Prosem dalam PDF
     */
    public function exportAll(Request $request)
    {
        try {
            $kodeTa = $request->query('kode_ta');
            
            $pdf = $this->service->generatePdfAll($kodeTa);
            
            $filename = "Prota_Prosem_All_" . now()->format('Ymd_His') . ".pdf";
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengunduh PDF: ' . $e->getMessage()
            ], 500);
        }
    }
}
