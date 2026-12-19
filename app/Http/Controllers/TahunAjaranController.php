<?php 

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TahunAjaranController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->string('search'));

        $query = TahunAjaran::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('TA', 'like', "%{$search}%")
                    ->orWhere('SEMESTER', 'like', "%{$search}%");
            });
        }

        $items = $query
            ->orderByDesc('IS_CURRENT')
            ->orderByDesc('TA')
            ->orderByDesc('SEMESTER')
            ->get()
            ->map(fn (TahunAjaran $item) => $this->transformTahunAjaran($item))
            ->values();

        return response()->json([
            'message' => 'Daftar semester dan tahun ajaran berhasil dimuat.',
            'data' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ta' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'is_current' => ['nullable', 'boolean'],
        ], [
            'ta.regex' => 'Format tahun ajaran harus YYYY/YYYY.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payload = $validator->validated();
        $isCurrent = (bool) ($payload['is_current'] ?? false);

        $exists = TahunAjaran::query()
            ->where('TA', $payload['ta'])
            ->where('SEMESTER', $payload['semester'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Semester dan tahun ajaran sudah ada.',
                'errors' => [
                    'ta' => ['Semester dan tahun ajaran sudah ada.'],
                ],
            ], 422);
        }

        if ($isCurrent) {
            TahunAjaran::query()->update(['IS_CURRENT' => 0]);
        }

        $kodeTa = ((int) TahunAjaran::query()->max('KODE_TA')) + 1;

        $tahunAjaran = TahunAjaran::query()->create([
            'KODE_TA' => $kodeTa,
            'TA' => $payload['ta'],
            'SEMESTER' => $payload['semester'],
            'IS_CURRENT' => $isCurrent ? 1 : 0,
        ]);

        return response()->json([
            'message' => 'Semester dan tahun ajaran berhasil ditambahkan.',
            'data' => $this->transformTahunAjaran($tahunAjaran),
        ], 201);
    }

    public function update(Request $request, int $kodeTa): JsonResponse
    {
        $tahunAjaran = TahunAjaran::query()->where('KODE_TA', $kodeTa)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'ta' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'is_current' => ['nullable', 'boolean'],
        ], [
            'ta.regex' => 'Format tahun ajaran harus YYYY/YYYY.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payload = $validator->validated();
        $isCurrent = (bool) ($payload['is_current'] ?? false);

        $exists = TahunAjaran::query()
            ->where('KODE_TA', '!=', $kodeTa)
            ->where('TA', $payload['ta'])
            ->where('SEMESTER', $payload['semester'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Semester dan tahun ajaran sudah ada.',
                'errors' => [
                    'ta' => ['Semester dan tahun ajaran sudah ada.'],
                ],
            ], 422);
        }

        if ($isCurrent) {
            TahunAjaran::query()->where('KODE_TA', '!=', $kodeTa)->update(['IS_CURRENT' => 0]);
        }

        $tahunAjaran->fill([
            'TA' => $payload['ta'],
            'SEMESTER' => $payload['semester'],
            'IS_CURRENT' => $isCurrent ? 1 : 0,
        ])->save();

        return response()->json([
            'message' => 'Semester dan tahun ajaran berhasil diperbarui.',
            'data' => $this->transformTahunAjaran($tahunAjaran),
        ]);
    }

    public function activate(int $kodeTa): JsonResponse
    {
        $tahunAjaran = TahunAjaran::query()->where('KODE_TA', $kodeTa)->firstOrFail();

        TahunAjaran::query()->update(['IS_CURRENT' => 0]);
        $tahunAjaran->IS_CURRENT = 1;
        $tahunAjaran->save();

        return response()->json([
            'message' => 'Semester dan tahun ajaran aktif berhasil diperbarui.',
            'data' => $this->transformTahunAjaran($tahunAjaran),
        ]);
    }

    public function destroy(int $kodeTa): JsonResponse
    {
        $tahunAjaran = TahunAjaran::query()->where('KODE_TA', $kodeTa)->firstOrFail();

        if ((int) $tahunAjaran->IS_CURRENT === 1) {
            return response()->json([
                'message' => 'Semester dan tahun ajaran yang sedang aktif tidak dapat dihapus. Aktifkan data lain terlebih dahulu.',
            ], 422);
        }

        try {
            $tahunAjaran->delete();

            return response()->json([
                'message' => 'Semester dan tahun ajaran berhasil dihapus.',
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Data semester dan tahun ajaran tidak dapat dihapus karena masih digunakan pada data lain.',
            ], 422);
        }
    }

    private function transformTahunAjaran(TahunAjaran $item): array
    {
        return [
            'kode_ta' => (int) $item->KODE_TA,
            'ta' => $item->TA,
            'semester' => $item->SEMESTER,
            'is_current' => (bool) $item->IS_CURRENT,
        ];
    }
}