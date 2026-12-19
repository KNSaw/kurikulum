<?php

namespace App\Http\Controllers\Api;

use App\Exports\LegerExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapNilaiController extends Controller
{
    public function getLeger(Request $request)
{
    $idKelas = $request->query('id_kelas', 101);

    $rawRecords = DB::table('dt_nilai')
        ->join('siswa_kelas', 'dt_nilai.ID_SISWA_KELAS', '=', 'siswa_kelas.ID_SISWA_KELAS')
        ->join('mst_siswa', 'siswa_kelas.ID_SISWA_TETAP', '=', 'mst_siswa.ID_SISWA_TETAP')
        ->join('mst_mapel', 'dt_nilai.KODE_MAPEL', '=', 'mst_mapel.KODE_MAPEL')
        ->join('mst_kelas', 'siswa_kelas.ID_KELAS', '=', 'mst_kelas.ID_KELAS')
        ->select(
            'mst_siswa.NAMA_SISWA_TETAP',
            'mst_mapel.KODE_MAPEL',
            'mst_mapel.NAMA_MAPEL',
            'dt_nilai.NILAI_KOMPONEN',
            'mst_kelas.KODE_KELAS'
        )
        ->where('siswa_kelas.ID_KELAS', $idKelas)
        ->where('dt_nilai.JENIS_NILAI', 'Nilai Akhir')
        ->get();

    if ($rawRecords->isEmpty()) {
        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }

    $namaKelas = $rawRecords->first()->KODE_KELAS;
    $mapelList = [];
    $rekapNilai = [];

    foreach ($rawRecords as $row) {
        // Daftarkan Mapel (agar unik)
        $mapelList[$row->KODE_MAPEL] = $row->NAMA_MAPEL;

        if (!isset($rekapNilai[$row->NAMA_SISWA_TETAP])) {
            $rekapNilai[$row->NAMA_SISWA_TETAP] = [
                'nama_siswa' => $row->NAMA_SISWA_TETAP,
                'nilai_mapel' => new \stdClass()
            ];
        }
        
        $kodeMapel = $row->KODE_MAPEL;
        $rekapNilai[$row->NAMA_SISWA_TETAP]['nilai_mapel']->$kodeMapel = $row->NILAI_KOMPONEN;
    }

    return response()->json([
        'success' => true,
        'kelas' => $namaKelas,
        'mata_pelajaran' => $mapelList,
        'rekap' => array_values($rekapNilai)
    ]);
}

    public function exportExcel(Request $request)
    {
        $response = $this->getLeger($request);
        $data = $response->getData();

        if (!$data->success) {
            return $response;
        }

        $namaFile = 'Leger_Nilai_' . str_replace(' ', '_', $data->kelas) . '.xlsx';

        return Excel::download(new LegerExport($data), $namaFile);
    }
}