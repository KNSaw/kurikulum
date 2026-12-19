<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MstMapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MstMapel::query();

        if ($request->filled('konsentrasi')) {
            $query->where('ID_KONSENTRASI_KEAHLIAN', $request->konsentrasi);
        }
        if ($request->filled('fase')) {
            $query->where('FASE', $request->fase);
        }

        $query->orderBy('NAMA_MAPEL', 'asc');

        $mapel = $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data mata pelajaran berhasil diambil',
            'data'    => $mapel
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

        $mapel = MstMapel::where('NAMA_MAPEL', 'like', '%' . $request->search . '%')
                         ->orderBy('NAMA_MAPEL', 'asc')
                         ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Hasil pencarian mata pelajaran',
            'data'    => $mapel
        ], 200);
    }

    // SHOW - Detail satu mapel
    // GET /api/mata-pelajaran/{kode_mapel}
    public function show($kode_mapel)
    {
        $mapel = MstMapel::where('KODE_MAPEL', $kode_mapel)->first();

        if (!$mapel) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mata pelajaran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail mata pelajaran',
            'data'    => $mapel
        ], 200);
    }
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'KODE_MAPEL'              => 'required|string|max:10',
            'NAMA_MAPEL'              => 'required|string|max:25',
            'ID_KURIKULUM'            => 'required|integer',
            'ID_PROG_KEAHLIAN'        => 'required|integer',
            'ID_KONSENTRASI_KEAHLIAN' => 'required|integer',
            'KATEGORI_KEJURUAN'       => 'required|string|max:10',
            'JP'                      => 'required|numeric|min:1',
            'TOTAL_JP'                => 'required|numeric|min:1',
            'FASE'                    => 'required|string|max:10',
            'SEMESTER_MAPEL'          => 'required|string|max:10',
        ], [
            'KODE_MAPEL.required'              => 'Kode Mapel wajib diisi.',
            'KODE_MAPEL.max'                   => 'Kode Mapel maksimal 10 karakter.',
            'NAMA_MAPEL.required'              => 'Nama Mapel wajib diisi.',
            'NAMA_MAPEL.max'                   => 'Nama Mapel maksimal 25 karakter.',
            'ID_KURIKULUM.required'            => 'Kurikulum wajib diisi.',
            'ID_PROG_KEAHLIAN.required'        => 'Program Keahlian wajib diisi.',
            'ID_KONSENTRASI_KEAHLIAN.required' => 'Konsentrasi Keahlian wajib diisi.',
            'KATEGORI_KEJURUAN.required'       => 'Kategori wajib diisi.',
            'JP.required'                      => 'Jam Pelajaran wajib diisi.',
            'JP.min'                           => 'Jam Pelajaran minimal 1.',
            'TOTAL_JP.required'                => 'Total JP wajib diisi.',
            'TOTAL_JP.min'                     => 'Total JP minimal 1.',
            'FASE.required'                    => 'Fase wajib diisi.',
            'SEMESTER_MAPEL.required'          => 'Semester wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $sudahAda = MstMapel::where('KODE_MAPEL', $request->KODE_MAPEL)->exists();

        if ($sudahAda) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode Mapel sudah digunakan. Gunakan kode lain.'
            ], 409);
        }

        $mapel                          = new MstMapel();
        $mapel->KODE_MAPEL              = $request->KODE_MAPEL;
        $mapel->ID_KURIKULUM            = $request->ID_KURIKULUM;
        $mapel->ID_PROG_KEAHLIAN        = $request->ID_PROG_KEAHLIAN;
        $mapel->ID_KONSENTRASI_KEAHLIAN = $request->ID_KONSENTRASI_KEAHLIAN;
        $mapel->KATEGORI_KEJURUAN       = $request->KATEGORI_KEJURUAN;
        $mapel->NAMA_MAPEL              = $request->NAMA_MAPEL;
        $mapel->JP                      = $request->JP;
        $mapel->TOTAL_JP                = $request->TOTAL_JP;
        $mapel->FASE                    = $request->FASE;
        $mapel->SEMESTER_MAPEL          = $request->SEMESTER_MAPEL;
        $mapel->IS_DELETE               = 0;
        $mapel->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Mata pelajaran berhasil ditambahkan',
            'data'    => $mapel
        ], 201);
    }

    public function update(Request $request, $kode_mapel)
    {
        $mapel = MstMapel::where('KODE_MAPEL', $kode_mapel)->first();

        if (!$mapel) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mata pelajaran tidak ditemukan'
            ], 404);
        }

        $validator = \Validator::make($request->all(), [
            'NAMA_MAPEL'              => 'required|string|max:25',
            'ID_KURIKULUM'            => 'required|integer',
            'ID_PROG_KEAHLIAN'        => 'required|integer',
            'ID_KONSENTRASI_KEAHLIAN' => 'required|integer',
            'KATEGORI_KEJURUAN'       => 'required|string|max:10',
            'JP'                      => 'required|numeric|min:1',
            'TOTAL_JP'                => 'required|numeric|min:1',
            'FASE'                    => 'required|string|max:10',
            'SEMESTER_MAPEL'          => 'required|string|max:10',
        ], [
            'NAMA_MAPEL.required'              => 'Nama Mapel wajib diisi.',
            'NAMA_MAPEL.max'                   => 'Nama Mapel maksimal 25 karakter.',
            'ID_KURIKULUM.required'            => 'Kurikulum wajib diisi.',
            'ID_PROG_KEAHLIAN.required'        => 'Program Keahlian wajib diisi.',
            'ID_KONSENTRASI_KEAHLIAN.required' => 'Konsentrasi Keahlian wajib diisi.',
            'KATEGORI_KEJURUAN.required'       => 'Kategori wajib diisi.',
            'JP.required'                      => 'Jam Pelajaran wajib diisi.',
            'JP.min'                           => 'Jam Pelajaran minimal 1.',
            'TOTAL_JP.required'                => 'Total JP wajib diisi.',
            'TOTAL_JP.min'                     => 'Total JP minimal 1.',
            'FASE.required'                    => 'Fase wajib diisi.',
            'SEMESTER_MAPEL.required'          => 'Semester wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $mapel->update([
            'NAMA_MAPEL'              => $request->NAMA_MAPEL,
            'ID_KURIKULUM'            => $request->ID_KURIKULUM,
            'ID_PROG_KEAHLIAN'        => $request->ID_PROG_KEAHLIAN,
            'ID_KONSENTRASI_KEAHLIAN' => $request->ID_KONSENTRASI_KEAHLIAN,
            'KATEGORI_KEJURUAN'       => $request->KATEGORI_KEJURUAN,
            'JP'                      => $request->JP,
            'TOTAL_JP'                => $request->TOTAL_JP,
            'FASE'                    => $request->FASE,
            'SEMESTER_MAPEL'          => $request->SEMESTER_MAPEL,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Mata pelajaran berhasil diubah',
            'data'    => $mapel
        ], 200);
    }

    // DESTROY - Soft Delete
    // Fungsionalitas No.22
    // DELETE /api/mata-pelajaran/{kode_mapel}
    public function destroy($kode_mapel)
    {
        $mapel = MstMapel::where('KODE_MAPEL', $kode_mapel)->first();

        if (!$mapel) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mata pelajaran tidak ditemukan'
            ], 404);
        }

        $diPakaiATP = DB::table('mst_arah_tujuan_pembelajaran as atp')
                        ->join('guru_mapel as gm', 'atp.ID_GURU_MAPEL', '=', 'gm.ID_GURU_MAPEL')
                        ->where('gm.KODE_MAPEL', $kode_mapel)
                        ->where('atp.IS_DELETE', 0)
                        ->count();

        $diPakaiJadwal = DB::table('tr_jadwal')
                           ->where('KODE_MAPEL', $kode_mapel)
                           ->count();

        $diPakaiLP = DB::table('tr_lesson_plan')
                       ->where('KODE_MAPEL', $kode_mapel)
                       ->count();

        if ($diPakaiATP > 0 || $diPakaiJadwal > 0 || $diPakaiLP > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mata pelajaran tidak dapat dihapus karena masih digunakan di ATP, Jadwal, atau Lesson Plan'
            ], 409);
        }

        $mapel->update(['IS_DELETE' => 1]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Mata pelajaran berhasil dihapus'
        ], 200);
    }
}