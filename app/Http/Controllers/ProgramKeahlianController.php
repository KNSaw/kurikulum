<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProgramKeahlian;
use Illuminate\Support\Facades\DB;

class ProgramKeahlianController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramKeahlian::where('IS_DELETE', 0);

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('NAMA_PROG_KEAHLIAN', 'like', "%$search%")
                    ->orWhere('ID_PROG_KEAHLIAN', 'like', "%$search%");
            });
        }

        return response()->json([
            'status' => true,
            'data' => $query->get()
        ]);
    }

    public function show($id)
    {
        $data = ProgramKeahlian::where('ID_PROG_KEAHLIAN', $id)
            ->where('IS_DELETE', 0)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'ID_KURIKULUM' => 'required|exists:mst_kurikulum,ID_KURIKULUM',
            'NAMA_PROG_KEAHLIAN' => 'required|max:255'
        ]);

        DB::beginTransaction();

        try {
            $isDuplicate = ProgramKeahlian::withoutGlobalScopes()
                ->where('ID_KURIKULUM', $request->ID_KURIKULUM)
                ->whereRaw('LOWER(NAMA_PROG_KEAHLIAN) = ?', [strtolower(trim((string) $request->NAMA_PROG_KEAHLIAN))])
                ->where(function ($query) {
                    $query->whereNull('IS_DELETE')
                        ->orWhere('IS_DELETE', 0);
                })
                ->exists();

            if ($isDuplicate) {
                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Program keahlian dengan nama yang sama sudah ada pada kurikulum ini'
                ], 422);
            }

            $nextId = (ProgramKeahlian::withoutGlobalScopes()->max('ID_PROG_KEAHLIAN') ?? 0) + 1;

            ProgramKeahlian::create([
                'ID_PROG_KEAHLIAN' => $nextId,
                'ID_KURIKULUM' => $request->ID_KURIKULUM,
                'NAMA_PROG_KEAHLIAN' => trim((string) $request->NAMA_PROG_KEAHLIAN),
                'IS_DELETE' => 0
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Program keahlian berhasil ditambahkan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Gagal menambahkan data program keahlian',
                'errors' => app()->environment('local') ? ['exception' => [$e->getMessage()]] : null
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ID_KURIKULUM' => 'required|exists:mst_kurikulum,ID_KURIKULUM',
            'NAMA_PROG_KEAHLIAN' => 'required|max:255'
        ]);

        $data = ProgramKeahlian::where('ID_PROG_KEAHLIAN', $id)
            ->where('IS_DELETE', 0)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $data->update([
            'ID_KURIKULUM' => $request->ID_KURIKULUM,
            'NAMA_PROG_KEAHLIAN' => $request->NAMA_PROG_KEAHLIAN
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate'
        ]);
    }

    public function softDelete($id)
    {
        $data = ProgramKeahlian::where('ID_PROG_KEAHLIAN', $id)
            ->where('IS_DELETE', 0)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $used = DB::table('ref_konsentrasi_keahlian')
            ->where('ID_PROG_KEAHLIAN', $id)
            ->where('IS_DELETE', 0)
            ->count();

        if ($used > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak bisa dihapus, masih digunakan pada konsentrasi keahlian'
            ], 400);
        }

        $data->update([
            'IS_DELETE' => 1
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus (soft delete)'
        ]);
    }
}
