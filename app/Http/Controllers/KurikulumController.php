<?php 

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\MstKurikulum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KurikulumController extends Controller
{
    private function getValidationMessages(): array
    {
        return [
            'nama_kurikulum.required' => 'Nama kurikulum wajib diisi.',
            'nama_kurikulum.max' => 'Nama kurikulum maksimal 100 karakter.',
            'no_sk_penetapan.required' => 'Nomor SK penetapan wajib diisi.',
            'no_sk_penetapan.max' => 'Nomor SK penetapan maksimal 100 karakter.',
            'status_kurikulum.required' => 'Status kurikulum wajib dipilih.',
            'status_kurikulum.in' => 'Status kurikulum harus Aktif atau Non-aktif.',
        ];
    }

    private function getValidationRules(): array
    {
        return [
            'nama_kurikulum' => ['required', 'string', 'max:100'],
            'no_sk_penetapan' => ['required', 'string', 'max:100'],
            'status_kurikulum' => ['required', 'in:Aktif,Non-aktif'],
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->string('search'));
        $status = trim((string) $request->string('status'));

        $query = MstKurikulum::query()
            ->withCount('mataPelajaran');

        if ($search !== '') {
            $query->where('NAMA_KURIKULUM', 'like', "%{$search}%");
        }

        if (in_array($status, ['Aktif', 'Non-aktif'], true)) {
            $query->where('STATUS_KURIKULUM', $status);
        }

        $items = $query
            ->orderByRaw("CASE WHEN STATUS_KURIKULUM = 'Aktif' THEN 0 ELSE 1 END")
            ->orderBy('NAMA_KURIKULUM')
            ->get()
            ->map(fn (MstKurikulum $item) => $this->transformKurikulum($item))
            ->values();

        return response()->json([
            'message' => 'Daftar kurikulum berhasil dimuat.',
            'data' => $items,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $kurikulum = MstKurikulum::query()
            ->where('ID_KURIKULUM', $id)
            ->withCount('mataPelajaran')
            ->firstOrFail();

        return response()->json([
            'message' => 'Detail kurikulum berhasil dimuat.',
            'data' => $this->transformKurikulum($kurikulum),
        ]);
    }

    public function options(): JsonResponse
    {
        $items = MstKurikulum::query()
            ->where('STATUS_KURIKULUM', 'Aktif')
            ->orderBy('NAMA_KURIKULUM')
            ->get()
            ->map(fn (MstKurikulum $item) => $this->transformKurikulumOption($item))
            ->values();

        return response()->json([
            'status' => true,
            'message' => 'Opsi kurikulum aktif berhasil dimuat.',
            'data' => $items,
            'options' => $items,
            'result' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make(
            $request->all(),
            $this->getValidationRules(),
            $this->getValidationMessages()
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payload = $this->normalizePayload($validator->validated());

        $exists = MstKurikulum::query()
            ->whereRaw('LOWER(NAMA_KURIKULUM) = ?', [mb_strtolower($payload['nama_kurikulum'])])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Nama kurikulum sudah digunakan.',
                'errors' => [
                    'nama_kurikulum' => ['Nama kurikulum sudah digunakan.'],
                ],
            ], 422);
        }

        $id = ((int) MstKurikulum::query()->max('ID_KURIKULUM')) + 1;
        $kurikulum = MstKurikulum::query()->create([
            'ID_KURIKULUM' => $id,
            'NAMA_KURIKULUM' => $payload['nama_kurikulum'],
            'NO_SK_PENETAPAN' => $payload['no_sk_penetapan'],
            'STATUS_KURIKULUM' => $payload['status_kurikulum'],
            'IS_DELETE' => 0,
        ]);

        return response()->json([
            'message' => 'Kurikulum berhasil ditambahkan.',
            'data' => $this->transformKurikulum($kurikulum->loadCount('mataPelajaran')),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $kurikulum = MstKurikulum::query()
            ->where('ID_KURIKULUM', $id)
            ->firstOrFail();

        $validator = Validator::make(
            $request->all(),
            $this->getValidationRules(),
            $this->getValidationMessages()
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payload = $this->normalizePayload($validator->validated());

        $exists = MstKurikulum::query()
            ->where('ID_KURIKULUM', '!=', $kurikulum->ID_KURIKULUM)
            ->whereRaw('LOWER(NAMA_KURIKULUM) = ?', [mb_strtolower($payload['nama_kurikulum'])])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Nama kurikulum sudah digunakan.',
                'errors' => [
                    'nama_kurikulum' => ['Nama kurikulum sudah digunakan.'],
                ],
            ], 422);
        }

        $kurikulum->fill([
            'NAMA_KURIKULUM' => $payload['nama_kurikulum'],
            'NO_SK_PENETAPAN' => $payload['no_sk_penetapan'],
            'STATUS_KURIKULUM' => $payload['status_kurikulum'],
        ])->save();

        return response()->json([
            'message' => 'Kurikulum berhasil diperbarui.',
            'data' => $this->transformKurikulum($kurikulum->loadCount('mataPelajaran')),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $kurikulum = MstKurikulum::query()
            ->where('ID_KURIKULUM', $id)
            ->firstOrFail();

        $kurikulum->IS_DELETE = 1;
        $kurikulum->save();

        return response()->json([
            'message' => 'Kurikulum berhasil dihapus secara soft delete.',
        ]);
    }

    public function export(): StreamedResponse|JsonResponse
    {
        $rows = DB::table('mst_kurikulum as k')
            ->leftJoin('mst_mapel as m', function ($join) {
                $join->on('m.ID_KURIKULUM', '=', 'k.ID_KURIKULUM')
                    ->where(function ($query) {
                        $query->whereNull('m.IS_DELETE')->orWhere('m.IS_DELETE', 0);
                    });
            })
            ->leftJoin('ref_program_keahlian as p', 'p.ID_PROG_KEAHLIAN', '=', 'm.ID_PROG_KEAHLIAN')
            ->leftJoin('ref_konsentrasi_keahlian as kk', 'kk.ID_KONSENTRASI_KEAHLIAN', '=', 'm.ID_KONSENTRASI_KEAHLIAN')
            ->where(function ($query) {
                $query->whereNull('k.IS_DELETE')->orWhere('k.IS_DELETE', 0);
            })
            ->where('k.STATUS_KURIKULUM', 'Aktif')
            ->orderBy('k.NAMA_KURIKULUM')
            ->orderBy('m.SEMESTER_MAPEL')
            ->orderBy('p.NAMA_PROG_KEAHLIAN')
            ->orderBy('kk.NAMA_KONSENTRASI_KEAHLIAN')
            ->orderBy('m.KATEGORI_KEJURUAN')
            ->orderBy('m.NAMA_MAPEL')
            ->get([
                'k.NAMA_KURIKULUM',
                'k.NO_SK_PENETAPAN',
                'k.STATUS_KURIKULUM',
                'm.KODE_MAPEL',
                'm.NAMA_MAPEL',
                'p.NAMA_PROG_KEAHLIAN',
                'kk.NAMA_KONSENTRASI_KEAHLIAN',
                'm.KATEGORI_KEJURUAN',
                'm.FASE',
                'm.SEMESTER_MAPEL',
                'm.JP',
                'm.TOTAL_JP',
            ]);

        if ($rows->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ada kurikulum aktif yang dapat diunduh.',
            ], 404);
        }

        $html = view('exports.kurikulum', [
            'rows' => $rows,
            'generatedAt' => now()->format('d-m-Y H:i:s'),
        ])->render();

        $filename = 'kurikulum-aktif-'.now()->format('Ymd-His').'.xls';

        return response()->streamDownload(function () use ($html) {
            echo $html;
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    private function transformKurikulum(MstKurikulum $kurikulum): array
    {
        return [
            'id' => (int) $kurikulum->ID_KURIKULUM,
            'value' => (int) $kurikulum->ID_KURIKULUM,
            'key' => (int) $kurikulum->ID_KURIKULUM,
            'ID_KURIKULUM' => (int) $kurikulum->ID_KURIKULUM,
            'nama' => $kurikulum->NAMA_KURIKULUM,
            'name' => $kurikulum->NAMA_KURIKULUM,
            'label' => $kurikulum->NAMA_KURIKULUM,
            'text' => $kurikulum->NAMA_KURIKULUM,
            'NAMA_KURIKULUM' => $kurikulum->NAMA_KURIKULUM,
            'no_sk' => $kurikulum->NO_SK_PENETAPAN,
            'NO_SK_PENETAPAN' => $kurikulum->NO_SK_PENETAPAN,
            'status' => $kurikulum->STATUS_KURIKULUM,
            'STATUS_KURIKULUM' => $kurikulum->STATUS_KURIKULUM,
            'mapel_count' => (int) ($kurikulum->mata_pelajaran_count ?? 0),
            'mata_pelajaran_count' => (int) ($kurikulum->mata_pelajaran_count ?? 0),
        ];
    }

    private function transformKurikulumOption(MstKurikulum $kurikulum): array
    {
        return [
            'id' => (int) $kurikulum->ID_KURIKULUM,
            'value' => (int) $kurikulum->ID_KURIKULUM,
            'key' => (int) $kurikulum->ID_KURIKULUM,
            'ID_KURIKULUM' => (int) $kurikulum->ID_KURIKULUM,
            'nama' => $kurikulum->NAMA_KURIKULUM,
            'name' => $kurikulum->NAMA_KURIKULUM,
            'label' => $kurikulum->NAMA_KURIKULUM,
            'text' => $kurikulum->NAMA_KURIKULUM,
            'NAMA_KURIKULUM' => $kurikulum->NAMA_KURIKULUM,
            'status' => $kurikulum->STATUS_KURIKULUM,
            'STATUS_KURIKULUM' => $kurikulum->STATUS_KURIKULUM,
        ];
    }

    private function normalizePayload(array $payload): array
    {
        $payload['nama_kurikulum'] = trim((string) $payload['nama_kurikulum']);
        $payload['no_sk_penetapan'] = trim((string) $payload['no_sk_penetapan']);

        return $payload;
    }
}
