<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MstKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = MstKelas::where('IS_DELETE', 0)
                         ->orderBy('KODE_KELAS', 'asc')
                         ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data kelas berhasil diambil',
            'data'    => $kelas
        ], 200);
    }
    public function search(Request $request)
    {
        if (!$request->filled('search')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Parameter search wajib diisi'
            ], 400);
        }

        $kelas = MstKelas::where('IS_DELETE', 0)
                         ->where('KODE_KELAS', 'like', '%' . $request->search . '%')
                         ->orderBy('KODE_KELAS', 'asc')
                         ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Hasil pencarian kelas',
            'data'    => $kelas
        ], 200);
    }
    public function show($id_kelas)
    {
        $kelas = MstKelas::where('ID_KELAS', $id_kelas)
                         ->where('IS_DELETE', 0)
                         ->first();

        if (!$kelas) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail kelas',
            'data'    => $kelas
        ], 200);
    }
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'ID_TINGKAT'  => 'required|integer',
            'KODE_KELAS'  => 'required|string|max:3',
            'KUOTA_KELAS' => 'nullable|integer|min:0',
        ], [
            'ID_TINGKAT.required'  => 'Tingkat wajib diisi.',
            'KODE_KELAS.required'  => 'Kode Kelas wajib diisi.',
            'KODE_KELAS.max'       => 'Kode Kelas maksimal 3 karakter.',
            'KUOTA_KELAS.integer'  => 'Kuota Kelas harus berupa angka.',
            'KUOTA_KELAS.min'      => 'Kuota Kelas minimal 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }
        $sudahAda = MstKelas::where('KODE_KELAS', $request->KODE_KELAS)
                            ->where('IS_DELETE', 0)
                            ->exists();

        if ($sudahAda) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode Kelas sudah digunakan. Gunakan kode lain.'
            ], 409);
        }
        $kelas              = new MstKelas();
        $kelas->ID_TINGKAT  = $request->ID_TINGKAT;
        $kelas->KODE_KELAS  = $request->KODE_KELAS;
        $kelas->KUOTA_KELAS = $request->KUOTA_KELAS ?? null;
        $kelas->IS_DELETE   = 0;
        $kelas->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kelas berhasil ditambahkan',
            'data'    => $kelas
        ], 201);
    }
    public function update(Request $request, $id_kelas)
    {
        $kelas = MstKelas::where('ID_KELAS', $id_kelas)
                         ->where('IS_DELETE', 0)
                         ->first();

        if (!$kelas) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        $validator = \Validator::make($request->all(), [
            'ID_TINGKAT'  => 'required|integer',
            'KODE_KELAS'  => 'required|string|max:3',
            'KUOTA_KELAS' => 'nullable|integer|min:0',
        ], [
            'ID_TINGKAT.required'  => 'Tingkat wajib diisi.',
            'KODE_KELAS.required'  => 'Kode Kelas wajib diisi.',
            'KODE_KELAS.max'       => 'Kode Kelas maksimal 3 karakter.',
            'KUOTA_KELAS.integer'  => 'Kuota Kelas harus berupa angka.',
            'KUOTA_KELAS.min'      => 'Kuota Kelas minimal 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }
        $sudahAda = MstKelas::where('KODE_KELAS', $request->KODE_KELAS)
                            ->where('ID_KELAS', '!=', $id_kelas)
                            ->where('IS_DELETE', 0)
                            ->exists();

        if ($sudahAda) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode Kelas sudah digunakan. Gunakan kode lain.'
            ], 409);
        }

        $kelas->ID_TINGKAT  = $request->ID_TINGKAT;
        $kelas->KODE_KELAS  = $request->KODE_KELAS;
        $kelas->KUOTA_KELAS = $request->KUOTA_KELAS ?? null;
        $kelas->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kelas berhasil diubah',
            'data'    => $kelas
        ], 200);
    }
    public function destroy($id_kelas)
    {
        $kelas = MstKelas::where('ID_KELAS', $id_kelas)
                         ->where('IS_DELETE', 0)
                         ->first();

        if (!$kelas) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        $adaSiswa = DB::table('siswa_kelas')
                      ->where('ID_KELAS', $id_kelas)
                      ->count();

        $adaLessonPlan = DB::table('tr_lesson_plan')
                           ->where('ID_KELAS', $id_kelas)
                           ->count();

        if ($adaSiswa > 0 || $adaLessonPlan > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kelas tidak dapat dihapus karena masih memiliki siswa atau digunakan di Lesson Plan'
            ], 409);
        }

        $kelas->update(['IS_DELETE' => 1]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kelas berhasil dihapus'
        ], 200);
    }
}