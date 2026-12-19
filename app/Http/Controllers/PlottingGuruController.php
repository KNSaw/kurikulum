<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlottingGuruRequest;
use App\Services\PlottingGuruService;
use Exception;
use Illuminate\Http\Request;

class PlottingGuruController extends Controller
{
    protected $service;

    public function __construct(PlottingGuruService $service)
    {
        $this->service = $service;
    }

    // Menampilkan daftar (No 90)
    public function index()
    {
        try {
            $data = $this->service->getAll();
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    // Menambah data (No 89)
    public function store(PlottingGuruRequest $request)
    {
        try {
            $data = $this->service->create($request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan',
                'data' => $data
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => null
            ], 400);
        }
    }

    // Mengubah data (No 91)
    public function update(PlottingGuruRequest $request, $id)
    {
        try {
            $data = $this->service->update($id, $request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diupdate',
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => null
            ], 400);
        }
    }

    // Menghapus data (No 92) - Hard Delete
    public function destroy($id)
    {
        try {
            $this->service->delete($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => null
            ], 400);
        }
    }

    // Mencari data (No 93) - Berdasarkan NIP atau Nama Mapel
    public function search(Request $request)
    {
        try {
            $keyword = $request->get('keyword');
            if (!$keyword) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Keyword pencarian wajib diisi',
                    'data' => null
                ], 400);
            }
            
            $data = $this->service->search($keyword);
            return response()->json([
                'status' => 'success',
                'message' => 'Hasil pencarian berhasil diambil',
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}