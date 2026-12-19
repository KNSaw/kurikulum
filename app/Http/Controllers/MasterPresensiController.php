<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MstKelas;
use App\Models\MstMapel;
use App\Models\TrJadwal;

class MasterPresensiController extends Controller
{
    public function kelasOptions()
    {
        $data = MstKelas::orderBy('KODE_KELAS', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id_kelas' => $item->ID_KELAS,
                    'nama_kelas' => $item->KODE_KELAS,
                ];
            });

        return response()->json([
            'message' => 'Data kelas berhasil diambil',
            'data' => $data,
        ]);
    }

    public function mapelOptions()
    {
        $data = MstMapel::orderBy('NAMA_MAPEL', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'kode_mapel' => $item->KODE_MAPEL,
                    'nama_mapel' => $item->NAMA_MAPEL,
                ];
            });

        return response()->json([
            'message' => 'Data mapel berhasil diambil',
            'data' => $data,
        ]);
    }

    public function jadwalOptions(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|exists:mst_mapel,KODE_MAPEL',
            'id_kelas' => 'nullable|integer',
        ]);

        $query = TrJadwal::with('mapel')
            ->where('KODE_MAPEL', $request->kode_mapel);

        /**
         * Pakai filter kelas hanya jika memang kolom ID_KELAS ada di tabel tr_jadwal.
         * Kalau kolom itu memang ada di database, query ini bisa dipakai.
         * Kalau tidak ada, hapus blok if ini.
         */
        if ($request->filled('id_kelas')) {
            $query->where('ID_KELAS', $request->id_kelas);
        }

        $data = $query
            ->orderBy('TGL_JADWAL', 'desc')
            ->get()
            ->map(function ($item) {
                $tanggal = $item->TGL_JADWAL
                    ? date('d-m-Y', strtotime($item->TGL_JADWAL))
                    : '-';

                $hari = $item->HARI_JADWAL ?: '-';
                $jamMulai = $item->JAM_MULAI_MAPEL ?: '-';
                $jamSelesai = $item->JAM_SELESAI_MAPEL ?: '-';

                return [
                    'id_tr_jadwal' => $item->ID_TR_JADWAL,
                    'kode_mapel' => $item->KODE_MAPEL,
                    'tanggal' => $item->TGL_JADWAL,
                    'label_jadwal' => $hari . ' | ' . $tanggal . ' | ' . $jamMulai . ' - ' . $jamSelesai,
                ];
            });

        return response()->json([
            'message' => 'Data jadwal berhasil diambil',
            'data' => $data,
        ]);
    }
}