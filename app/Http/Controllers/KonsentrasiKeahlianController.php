<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\KonsentrasiKeahlian;

class KonsentrasiKeahlianController extends Controller
{
    public function index(Request $request)
    {
        $query = KonsentrasiKeahlian::query();

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('NAMA_KONSENTRASI_KEAHLIAN', 'like', "%$search%")
                    ->orWhere('ID_KONSENTRASI_KEAHLIAN', 'like', "%$search%");
            });
        }

        return response()->json([
            'status' => true,
            'data' => $query->get()
        ]);
    }

    public function show($id)
    {
        $data = KonsentrasiKeahlian::where('ID_KONSENTRASI_KEAHLIAN', $id)->first();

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
            'ID_PROG_KEAHLIAN' => 'required|exists:ref_program_keahlian,ID_PROG_KEAHLIAN',
            'NAMA_KONSENTRASI_KEAHLIAN' => 'required|max:255'
        ]);

        $program = DB::table('ref_program_keahlian')
            ->where('ID_PROG_KEAHLIAN', $request->ID_PROG_KEAHLIAN)
            ->where(function ($query) {
                $query->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0);
            })
            ->first();

        if (!$program) {
            return response()->json([
                'status' => false,
                'message' => 'Program keahlian tidak valid / sudah dihapus'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $isDuplicate = KonsentrasiKeahlian::withoutGlobalScopes()
                ->where('ID_PROG_KEAHLIAN', $request->ID_PROG_KEAHLIAN)
                ->whereRaw('LOWER(NAMA_KONSENTRASI_KEAHLIAN) = ?', [strtolower(trim((string) $request->NAMA_KONSENTRASI_KEAHLIAN))])
                ->where(function ($query) {
                    $query->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0);
                })
                ->exists();

            if ($isDuplicate) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Konsentrasi keahlian sudah ada pada program keahlian yang dipilih'
                ], 422);
            }

            $nextId = (KonsentrasiKeahlian::withoutGlobalScopes()->max('ID_KONSENTRASI_KEAHLIAN') ?? 0) + 1;

            KonsentrasiKeahlian::create([
                'ID_KONSENTRASI_KEAHLIAN' => $nextId,
                'ID_PROG_KEAHLIAN' => $request->ID_PROG_KEAHLIAN,
                'NAMA_KONSENTRASI_KEAHLIAN' => trim((string) $request->NAMA_KONSENTRASI_KEAHLIAN),
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Konsentrasi keahlian berhasil ditambahkan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Gagal menambahkan data konsentrasi keahlian',
                'errors' => app()->environment('local') ? ['exception' => [$e->getMessage()]] : null
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ID_PROG_KEAHLIAN' => 'required|exists:ref_program_keahlian,ID_PROG_KEAHLIAN',
            'NAMA_KONSENTRASI_KEAHLIAN' => 'required|max:255'
        ]);

        $data = KonsentrasiKeahlian::where('ID_KONSENTRASI_KEAHLIAN', $id)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $data->update([
            'ID_PROG_KEAHLIAN' => $request->ID_PROG_KEAHLIAN,
            'NAMA_KONSENTRASI_KEAHLIAN' => $request->NAMA_KONSENTRASI_KEAHLIAN
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate'
        ]);
    }

    public function softDelete($id)
    {
        $data = KonsentrasiKeahlian::where('ID_KONSENTRASI_KEAHLIAN', $id)->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $used = DB::table('mst_mapel')
            ->where('ID_KONSENTRASI_KEAHLIAN', $id)
            ->count();

        if ($used > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak bisa dihapus, masih digunakan pada data mapel'
            ], 400);
        }

        $data->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
