<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class PenempatanSiswaController extends Controller
{

    public function index()
    {
        $siswas = DB::table('mst_siswa')->get();
        $kelas = DB::table('mst_kelas')->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'siswas' => $siswas,
                'kelas' => $kelas
            ]
        ]);
    }


    public function index_penempatan()
    {
        $penempatans = DB::table('hst_kelas')
            ->join('mst_siswa', 'hst_kelas.ID_SISWA_TETAP', '=', 'mst_siswa.ID_SISWA_TETAP')
            ->join('mst_kelas', 'hst_kelas.KELAS', '=', 'mst_kelas.ID_KELAS')
            ->select('hst_kelas.*', 'mst_siswa.NAMA_SISWA_TETAP', 'mst_kelas.KODE_KELAS')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $penempatans
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_kelas' => 'required',
        ], [
            'id_siswa.required' => 'Pilih siswa terlebih dahulu!',
            'id_kelas.required' => 'Pilih kelas terlebih dahulu!',
        ]);

        DB::table('hst_kelas')->insert([
            'ID_SISWA_TETAP' => $request->id_siswa,
            'KELAS'          => $request->id_kelas,
            'KODE_TA'        => 2025,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Siswa berhasil ditempatkan!'
        ], 201);
    }


    public function edit_penempatan($id)
    {
        $penempatan = DB::table('hst_kelas')->where('ID_HST_KELAS', $id)->first();
        
        if (!$penempatan) {
            return response()->json(['message' => 'Data penempatan tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $penempatan
        ]);
    }


    public function update_penempatan(Request $request, $id)
    {
        $request->validate([
            'id_kelas' => 'required',
        ]);

        DB::table('hst_kelas')
            ->where('ID_HST_KELAS', $id)
            ->update([
                'KELAS' => $request->id_kelas,
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Penempatan siswa berhasil diubah!'
        ]);
    }

    
    public function delete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return response()->json(['message' => 'Pilih minimal satu siswa untuk dihapus!'], 400);
        }
        
        DB::table('hst_kelas')->whereIn('ID_HST_KELAS', $ids)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Siswa yang dipilih berhasil dikeluarkan dari kelas.'
        ]);
    }
}