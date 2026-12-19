<?php

namespace App\Http\Controllers;

use App\Models\PengajuanMitra;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PengajuanMitraController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        // 1. Inisialisasi query dengan relasi mitraPkl dan siswa (agar koordinator tahu siapa yang mengajukan)
        $query = PengajuanMitra::with(['mitraPkl', 'siswa']);

        // 2. Filter Role: Jika bukan koordinator, hanya boleh lihat milik sendiri
        if (!Auth::user()->hasRole('koordinator_pkl')) {
            $query->where('ID_SISWA', Auth::id());
        }

        if ($request->has('status')) {
            $query->where('STATUS_PENGAJUAN', $request->status);
        }

        $pengajuanList = $query->latest()->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar pengajuan mitra berhasil diambil',
            'data'    => $pengajuanList,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ID_MITRA_PKL' => 'required|exists:mitra_pkl,ID_MITRA_PKL',
            'CATATAN'      => 'nullable|string|max:500',
        ], [
            'ID_MITRA_PKL.required' => 'Mitra PKL wajib dipilih.',
            'ID_MITRA_PKL.exists'   => 'Mitra PKL yang dipilih tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $sudahAda = PengajuanMitra::where('ID_SISWA', Auth::id())
            ->where('ID_MITRA_PKL', $request->ID_MITRA_PKL)
            ->where('STATUS_PENGAJUAN', PengajuanMitra::STATUS_PENGAJUAN)
            ->exists();

        if ($sudahAda) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda sudah memiliki pengajuan aktif untuk mitra ini.',
            ], 409);
        }

        $pengajuan = PengajuanMitra::create([
            'ID_SISWA'         => Auth::id(),
            'ID_MITRA_PKL'     => $request->ID_MITRA_PKL,
            'STATUS_PENGAJUAN' => PengajuanMitra::STATUS_PENGAJUAN,
            'CATATAN'          => $request->CATATAN ?? null,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengajuan mitra berhasil ditambahkan',
            'data'    => $pengajuan->load('mitraPkl'),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $pengajuan = PengajuanMitra::where('ID_SISWA', Auth::id())->find($id);

        if (!$pengajuan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pengajuan tidak ditemukan.',
            ], 404);
        }

        if ($pengajuan->STATUS_PENGAJUAN !== PengajuanMitra::STATUS_PENGAJUAN) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pengajuan hanya dapat diubah selama berstatus "Pengajuan".',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'ID_MITRA_PKL' => 'sometimes|required|exists:mitra_pkl,ID_MITRA_PKL',
            'CATATAN'      => 'nullable|string|max:500',
        ], [
            'ID_MITRA_PKL.required' => 'Mitra PKL wajib dipilih.',
            'ID_MITRA_PKL.exists'   => 'Mitra PKL yang dipilih tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $pengajuan->update($validator->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Data pengajuan berhasil diperbarui',
            'data'    => $pengajuan->fresh()->load('mitraPkl'),
        ], 200);
    }

    public function cancel(int $id): JsonResponse
    {
        $pengajuan = PengajuanMitra::where('ID_SISWA', Auth::id())->find($id);

        if (!$pengajuan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pengajuan tidak ditemukan.',
            ], 404);
        }

        if ($pengajuan->STATUS_PENGAJUAN !== PengajuanMitra::STATUS_PENGAJUAN) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Hanya pengajuan dengan status "Pengajuan" yang dapat dibatalkan.',
            ], 409);
        }

        $pengajuan->update([
            'STATUS_PENGAJUAN' => PengajuanMitra::STATUS_TIDAK_RELEVAN,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengajuan berhasil dibatalkan (status diubah menjadi Tidak Relevan)',
            'data'    => $pengajuan->fresh()->load('mitraPkl'),
        ], 200);
    }

    public function search(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'keyword' => 'required|string|min:1|max:255',
            'status'  => 'nullable|in:Pengajuan,Aktif,Tidak Relevan',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Parameter pencarian tidak valid',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $keyword = $request->keyword;
        $query = PengajuanMitra::with(['mitraPkl', 'siswa']);

        // Filter Role: Sama seperti index
        if (!Auth::user()->hasRole('koordinator_pkl')) {
            $query->where('ID_SISWA', Auth::id());
        }

        $query->whereHas('mitraPkl', function ($q) use ($keyword) {
            $q->where('NAMA_MITRA_PKL', 'LIKE', "%{$keyword}%");
        });

        if ($request->has('status')) {
            $query->where('STATUS_PENGAJUAN', $request->status);
        }

        $results = $query->latest()->get();

        return response()->json([
            'status'  => 'success',
            'message' => "Ditemukan {$results->count()} riwayat pengajuan",
            'data'    => $results,
        ], 200);
    }

    public function verifikasiPengajuan(Request $request, int $id): JsonResponse
    {
        
        $request->validate([
            'status_baru' => 'required|in:Aktif,Tidak Relevan',
            'confirm'     => 'required|accepted',
        ], [
            'status_baru.required' => 'Status verifikasi harus ditentukan.',
            'status_baru.in'       => 'Status hanya boleh Aktif atau Tidak Relevan.',
            'confirm.accepted'     => 'Tindakan harus dikonfirmasi.',
        ]);

        \DB::beginTransaction();

        try {
            $pengajuan = PengajuanMitra::with('mitraPkl')->findOrFail($id);

            if ($pengajuan->STATUS_PENGAJUAN !== PengajuanMitra::STATUS_PENGAJUAN) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pengajuan ini sudah pernah diverifikasi sebelumnya.',
                ], 400);
            }

            $pengajuan->update([
                'STATUS_PENGAJUAN' => $request->status_baru
            ]);

            if ($pengajuan->mitraPkl) {
                $pengajuan->mitraPkl->update([
                    'STATUS_MITRA_PKL' => $request->status_baru
                ]);
            }

            \DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => "Pengajuan berhasil diverifikasi sebagai: {$request->status_baru}",
                'data'    => $pengajuan->fresh()->load('mitraPkl'),
            ], 200);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal melakukan verifikasi: ' . $e->getMessage(),
            ], 500);
        }
    }
}