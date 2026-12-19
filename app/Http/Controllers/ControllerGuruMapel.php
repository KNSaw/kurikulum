<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use App\Models\PklSiswa;
use App\Models\Karyawan;

class ControllerGuruMapel extends Controller
{
    public function index()
    {
        $guru = Karyawan::with('mapel')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $guru
        ]);
    }


    public function assignMapel(Request $request, $nip)
    {
        $request->validate([
            'KODE_MAPEL' => 'required|exists:mst_mapel,KODE_MAPEL'
        ]);

        $guru = Karyawan::findOrFail($nip);

        $guru->mapel()->attach($request->KODE_MAPEL);

        return response()->json([
            'status' => 'success',
            'message' => 'Mapel berhasil ditambahkan ke guru'
        ]);
    }

    public function show($nip)
    {
        $guru = Karyawan::with('mapel')->findOrFail($nip);

        return response()->json([
            'status' => 'success',
            'data'   => $guru
        ]);
    }

    public function removeMapel(Request $request, $nip)
    {
        $request->validate([
            'KODE_MAPEL' => 'required|exists:mst_mapel,KODE_MAPEL'
        ]);

        $guru = Karyawan::findOrFail($nip);

        $guru->mapel()->detach($request->KODE_MAPEL);

        return response()->json([
            'status' => 'success',
            'message' => 'Mapel berhasil dihapus dari guru'
        ]);
    }

    public function updateMapel(Request $request, $nip)
    {
        $request->validate([
            'KODE_MAPEL_LAMA' => 'required|exists:mst_mapel,KODE_MAPEL',
            'KODE_MAPEL_BARU' => 'required|exists:mst_mapel,KODE_MAPEL',
        ]);

        $guru = Karyawan::findOrFail($nip);

        $guru->mapel()->detach($request->KODE_MAPEL_LAMA);
        $guru->mapel()->attach($request->KODE_MAPEL_BARU);

        return response()->json([
            'status' => 'success',
            'message' => 'Plotting mapel guru berhasil diubah'
        ]);
    }


}