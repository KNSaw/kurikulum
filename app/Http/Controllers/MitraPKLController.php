<?php

namespace App\Http\Controllers;

use App\Models\MitraPkl;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class MitraPklController extends Controller
{
    private const VALID_STATUS = ['Aktif', 'Tidak Relevan', 'Pengajuan'];

    public function index(Request $request): JsonResponse
    {
        $query = MitraPkl::query();

        if ($request->has('status')) {
            $query->where('STATUS_MITRA_PKL', $request->status);
        }

        $mitraPkl = $query->orderBy('NAMA_MITRA_PKL')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar Mitra PKL berhasil diambil',
            'data'    => $mitraPkl,
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $mitraPkl = MitraPkl::find($id);

        if (!$mitraPkl) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mitra PKL tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail Mitra PKL berhasil diambil',
            'data'    => $mitraPkl,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $this->normalizePayload($request, false);

        $validator = Validator::make($payload, [
            'NAMA_MITRA_PKL'   => 'required|string|max:255',
            'STATUS_MITRA_PKL' => 'required|in:Aktif,Tidak Relevan,Pengajuan',
            'ALAMAT_MITRA_PKL' => 'required|string',
            'NO_TELP_MITRA_PKL'=> 'nullable|string|max:20',
            'JARAK_TEMPAT_PKL' => 'nullable|numeric|min:0',
            'NO_MOU_PKL'       => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $mitraPkl = MitraPkl::create($validator->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Mitra PKL berhasil ditambahkan',
            'data'    => $mitraPkl,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $mitraPkl = MitraPkl::find($id);

        if (!$mitraPkl) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mitra PKL tidak ditemukan',
            ], 404);
        }

        $payload = $this->normalizePayload($request, true);

        $validator = Validator::make($payload, [
            'NAMA_MITRA_PKL'   => 'sometimes|required|string|max:255',
            'STATUS_MITRA_PKL' => 'sometimes|required|in:Aktif,Tidak Relevan,Pengajuan',
            'ALAMAT_MITRA_PKL' => 'sometimes|required|string',
            'NO_TELP_MITRA_PKL'=> 'nullable|string|max:20',
            'JARAK_TEMPAT_PKL' => 'nullable|numeric|min:0',
            'NO_MOU_PKL'       => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $mitraPkl->update($validator->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Data Mitra PKL berhasil diperbarui',
            'data'    => $mitraPkl->fresh(),
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $mitraPkl = MitraPkl::find($id);

        if (!$mitraPkl) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mitra PKL tidak ditemukan',
            ], 404);
        }

        if ($mitraPkl->STATUS_MITRA_PKL === 'Tidak Relevan') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mitra PKL sudah berstatus Tidak Relevan',
            ], 409);
        }

        $mitraPkl->update(['STATUS_MITRA_PKL' => 'Tidak Relevan']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Mitra PKL berhasil dihapus (status diubah menjadi Tidak Relevan)',
            'data'    => $mitraPkl->fresh(),
        ], 200);
    }

    public function search(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'keyword' => 'nullable|string|min:1|max:255',
            'search'  => 'nullable|string|min:1|max:255',
            'q'       => 'nullable|string|min:1|max:255',
            'status'  => 'nullable|in:Aktif,Tidak Relevan,Pengajuan',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Parameter pencarian tidak valid',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $keyword = $request->keyword ?? $request->search ?? $request->q;

        if (!filled($keyword)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Parameter pencarian tidak valid',
                'errors'  => ['keyword' => ['Keyword pencarian wajib diisi.']],
            ], 422);
        }

        $query = MitraPkl::where(function ($q) use ($keyword) {
            $q->where('NAMA_MITRA_PKL', 'LIKE', "%{$keyword}%")
              ->orWhere('ALAMAT_MITRA_PKL', 'LIKE', "%{$keyword}%");
        });

        if ($request->has('status')) {
            $query->where('STATUS_MITRA_PKL', $request->status);
        }

        $results = $query->orderBy('NAMA_MITRA_PKL')->get();

        return response()->json([
            'status'  => 'success',
            'message' => "Ditemukan {$results->count()} Mitra PKL",
            'data'    => $results,
        ], 200);
    }

    private function normalizePayload(Request $request, bool $isUpdate): array
    {
        $payload = $request->all();

        $name = $payload['NAMA_MITRA_PKL']
            ?? $payload['nama_mitra_pkl']
            ?? $payload['nama_mitra']
            ?? $payload['nama_industri']
            ?? $payload['nama']
            ?? null;

        $address = $payload['ALAMAT_MITRA_PKL']
            ?? $payload['alamat_mitra_pkl']
            ?? $payload['alamat_mitra']
            ?? $payload['alamat_industri']
            ?? $payload['alamat']
            ?? null;

        $status = $payload['STATUS_MITRA_PKL']
            ?? $payload['status_mitra_pkl']
            ?? $payload['status_mou']
            ?? $payload['status']
            ?? null;

        if (is_string($status)) {
            $status = trim($status);

            if (strcasecmp($status, 'aktif') === 0) {
                $status = 'Aktif';
            } elseif (strcasecmp($status, 'pengajuan') === 0) {
                $status = 'Pengajuan';
            } elseif (
                strcasecmp($status, 'tidak relevan') === 0
                || strcasecmp($status, 'nonaktif') === 0
                || strcasecmp($status, 'dibatalkan') === 0
            ) {
                $status = 'Tidak Relevan';
            }
        }

        $normalized = [
            'NAMA_MITRA_PKL' => $name,
            'ALAMAT_MITRA_PKL' => $address,
            'STATUS_MITRA_PKL' => $status ?? ($isUpdate ? null : 'Pengajuan'),
            'NO_TELP_MITRA_PKL' => $payload['NO_TELP_MITRA_PKL'] ?? $payload['no_telp_mitra_pkl'] ?? $payload['no_telp'] ?? $payload['telepon'] ?? null,
            'JARAK_TEMPAT_PKL' => $payload['JARAK_TEMPAT_PKL'] ?? $payload['jarak_tempat_pkl'] ?? $payload['jarak'] ?? null,
            'NO_MOU_PKL' => $payload['NO_MOU_PKL'] ?? $payload['no_mou_pkl'] ?? $payload['nomor_mou'] ?? $payload['no_mou'] ?? null,
        ];

        if ($isUpdate) {
            return collect($normalized)
                ->filter(fn ($value) => $value !== null)
                ->all();
        }

        return $normalized;
    }
}
