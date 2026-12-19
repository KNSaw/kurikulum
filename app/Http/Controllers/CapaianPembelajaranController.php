<?php

namespace App\Http\Controllers;

use App\Exports\CapaianPembelajaranExport;
use App\Http\Controllers\Controller;
use App\Models\MstCapaianPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\CpGeneratorService;

class CapaianPembelajaranController extends Controller
{

    protected $cpGenerator;

    public function __construct(
        CpGeneratorService $cpGenerator
    ) {
        $this->cpGenerator = $cpGenerator;
    }

        public function generateDescription(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|string',
            'mapel' => 'required|string',
            'nilai' => 'required|numeric',
            'alpha' => 'nullable|integer',
        ]);

        $result = $this->cpGenerator->generate([
            'nama_siswa' => $request->nama_siswa,
            'mapel' => $request->mapel,
            'nilai' => $request->nilai,
            'alpha' => $request->alpha,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Deskripsi CP berhasil dibuat',
            'data' => $result,
        ]);
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $cpList = MstCapaianPembelajaran::query()
            ->where('IS_DELETE', 0);

        if ($request->filled('search')) {
            $keyword = trim((string) $request->search);
            $cpList->where(function ($q) use ($keyword) {
                $q->where('DESKRIPSI_CAP_PEMB', 'like', '%' . $keyword . '%')
                    ->orWhere('ELEMEN_CAP_PEMB', 'like', '%' . $keyword . '%');
            });
        }

        $cpList = $cpList->orderBy('ID_CAP_PEMB', 'asc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data capaian pembelajaran berhasil diambil',
            'data'    => $cpList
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

        $cpList = MstCapaianPembelajaran::where('IS_DELETE', 0)
                                        ->where('DESKRIPSI_CAP_PEMB', 'like',
                                                '%' . $request->search . '%')
                                        ->orderBy('ID_CAP_PEMB', 'asc')
                                        ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Hasil pencarian capaian pembelajaran',
            'data'    => $cpList
        ], 200);
    }

    public function show($id_cap_pemb)
    {
        $cp = MstCapaianPembelajaran::where('ID_CAP_PEMB', $id_cap_pemb)
                                    ->where('IS_DELETE', 0)
                                    ->first();

        if (!$cp) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Capaian Pembelajaran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail capaian pembelajaran',
            'data'    => $cp
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'ELEMEN_CAP_PEMB'    => 'required|string|max:254',
            'DESKRIPSI_CAP_PEMB' => 'required|string|max:254',
        ], [
            'ELEMEN_CAP_PEMB.required'    => 'Elemen CP wajib diisi.',
            'ELEMEN_CAP_PEMB.max'         => 'Elemen CP maksimal 254 karakter.',
            'DESKRIPSI_CAP_PEMB.required' => 'Deskripsi CP wajib diisi.',
            'DESKRIPSI_CAP_PEMB.max'      => 'Deskripsi CP maksimal 254 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $cp = MstCapaianPembelajaran::create([
            'ELEMEN_CAP_PEMB'    => $request->ELEMEN_CAP_PEMB,
            'DESKRIPSI_CAP_PEMB' => $request->DESKRIPSI_CAP_PEMB,
            'IS_DELETE'          => 0,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Capaian Pembelajaran berhasil ditambahkan',
            'data'    => $cp
        ], 201);
    }

    public function update(Request $request, $id_cap_pemb)
    {
        $cp = MstCapaianPembelajaran::where('ID_CAP_PEMB', $id_cap_pemb)
                                    ->where('IS_DELETE', 0)
                                    ->first();

        if (!$cp) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Capaian Pembelajaran tidak ditemukan'
            ], 404);
        }

        $validator = \Validator::make($request->all(), [
            'ELEMEN_CAP_PEMB'    => 'required|string|max:254',
            'DESKRIPSI_CAP_PEMB' => 'required|string|max:254',
        ], [
            'ELEMEN_CAP_PEMB.required'    => 'Elemen CP wajib diisi.',
            'ELEMEN_CAP_PEMB.max'         => 'Elemen CP maksimal 254 karakter.',
            'DESKRIPSI_CAP_PEMB.required' => 'Deskripsi CP wajib diisi.',
            'DESKRIPSI_CAP_PEMB.max'      => 'Deskripsi CP maksimal 254 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $cp->update([
            'ELEMEN_CAP_PEMB'    => $request->ELEMEN_CAP_PEMB,
            'DESKRIPSI_CAP_PEMB' => $request->DESKRIPSI_CAP_PEMB,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Capaian Pembelajaran berhasil diubah',
            'data'    => $cp
        ], 200);
    }

    public function destroy($id_cap_pemb)
    {
        $cp = MstCapaianPembelajaran::where('ID_CAP_PEMB', $id_cap_pemb)
                                    ->where('IS_DELETE', 0)
                                    ->first();

        if (!$cp) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Capaian Pembelajaran tidak ditemukan'
            ], 404);
        }

        $dipakai = DB::table('mst_tujuan_pembelajaran')
                     ->where('ID_CAP_PEMB', $id_cap_pemb)
                     ->where('IS_DELETE', 0)
                     ->count();

        if ($dipakai > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Capaian Pembelajaran tidak dapat dihapus karena masih digunakan di Tujuan Pembelajaran'
            ], 409);
        }

        $cp->update(['IS_DELETE' => 1]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Capaian Pembelajaran berhasil dihapus'
        ], 200);
    }

    public function download()
    {
        $search = request()->query('search');
        $filename = 'data_capaian_pembelajaran_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new CapaianPembelajaranExport($search), $filename);
    }
}
